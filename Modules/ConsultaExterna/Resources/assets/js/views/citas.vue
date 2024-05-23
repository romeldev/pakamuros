<template>
    <v-row class="ma-3">
        <v-col cols="12" sm="3">
            <v-row>
                <v-col cols="12">
                    <v-text-field outlined dense type="month" label="Periodo" v-model="form.Periodo" hide-details="auto"
                        :error="form.errors.has('Periodo')" :error-message="form.errors.get('Periodo')"
                        :loading="form.busy"></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="especialidades" label="Servicio"
                        v-model="form.IdEspecialidad" hide-details="auto" clearable
                        :error="form.errors.has('IdEspecialidad')" @change="changeEspecialidad()"
                        :error-message="form.errors.get('IdEspecialidad')"></v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="medicosComp" item-value="IdMedico"
                        item-text="ApellidosNombres" label="Medico" v-model="form.IdMedico" hide-details="auto"
                        clearable :error="form.errors.has('IdMedico')" :error-message="form.errors.get('IdMedico')"
                        @change="changeMedico()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="consultorioComp" item-value="IdServicio" item-text="Nombre"
                        label="Consultorios" v-model="form.IdServicio" hide-details="auto"
                        :error="form.errors.has('IdServicio')" clearable
                        :error-message="form.errors.get('IdServicio')"
                        @change="changeConsultorio2()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="programacionesFiltradas" item-value="IdProgramacion"
                        label="Programaciones" v-model="form.IdProgramacion" hide-details="auto" clearable
                        @change="changeProgramacion()" :error="form.errors.has('IdProgramacion')"
                        :error-message="form.errors.get('IdProgramacion')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-btn @click="clear()" color="error" block outlined>LIMPIAR FILTROS</v-btn>
                </v-col>
                <v-col cols="12">
                    <v-alert dense text type="warning">
                        <!-- <template v-slot:prepend-inner>
                            <v-icon>mdi-information</v-icon>
                        </template> -->
                        <v-row>
                            <v-col cols="12">
                                <template v-if="form.Fecha">
                                    <span>FECHA: </span>{{ $moment(form.Fecha).format('DD-MM-YYYY') }} <br>
                                </template>
                                <template v-if="form.IdProgramacion">
                                    <template v-if="!form.Fecha">
                                        <span>FECHA: </span>{{ programacion.Fecha ? $moment(programacion?.Fecha).format('DD-MM-YYYY'): '' }} <br>
                                    </template>
                                    <span>HORA INICIO: </span>{{ programacion?.HoraInicio }} <br>
                                    <span>HORA FIN: </span>{{ programacion?.HoraFin }} <br>
                                    <span>Medico: </span>{{ medicos.find(x => x.IdMedico ==
                        programacion.IdMedico)?.ApellidosNombres }} <br>
                                    <span>Consultorio: </span>{{ servicios.find(x => x.IdServicio ==
                        programacion.IdServicio)?.Nombre }}
                                </template>
                            </v-col>
                        </v-row>
                    </v-alert>
                </v-col>
            </v-row>
        </v-col>
        <v-col cols="12" sm="3">
            <CitaCupos ref="CitaCupos" :programacion="programacion" v-model="citas" @submited="submitedCitas"
                @updateCupo="updateCupo" />
        </v-col>
        <v-col cols="12" sm="6">
            <CitaCalendario ref="CitaCalendario" :periodo="form.Periodo" :programacion="programacion"
                :programaciones="programacionesFiltradasWithoutFecha" :fechasProgramadas="fechasProgramadas"
                v-model="form.Fecha" />
            <ProgramacionInf v-model="form.IdCuenta" @keydown:enter="getCitaByCuenta()" :loading="form.busy"
                :citas="programacion?.CitasCount" :disponible="programacion?.CuposFreeCount"
                :errorMessages="form.errors.get('IdCuenta')" />
            <div class="custom-scroll">
                <CitaList :citas="citas" :Cuenta="form.IdCuenta" />
            </div>
        </v-col>
    </v-row>
</template>

<script>
import CitaCalendario from '../components/Cita/CitaCalendario.vue'
import CitaCupos from '../components/Cita/CitaCupos.vue'
import CitaList from '../components/Cita/CitaList.vue'
import ProgramacionInf from '../components/Cita/ProgramacionInfo.vue'

export default {
    components: {
        CitaCalendario,
        CitaCupos,
        CitaList,
        ProgramacionInf
    },


    data() {
        return {
            form: new Form({
                IdEspecialidad: null, //servicio
                IdServicio: null,
                IdMedico: null,

                //iniciar con el peridodo actual usandu $moent
                Periodo: this.$moment().format('YYYY-MM'),
                Fecha: null,
                IdProgramacion: null,
                IdCuenta: null
                // Periodo: '2023-08'
            }),

            especialidades: [],
            programaciones: [],
            programacionesByServicio: [],
            servicios: [],
            medicos: [],
            medicoslist: [],

            loadingProgramaciones: false,
            loadingMedicos: false,

            citas: []
        }
    },

    watch: {
        'form.Periodo': {
            handler: function (val, oldVal) {
                this.changePeriodo()
            },
            deep: true
        },
        'form.Fecha': {
            handler: function (val, oldVal) {
                this.form.IdProgramacion = null
                this.$refs.CitaCupos.clear()
            },
            deep: true
        },
        programacionesFiltradas(val) {
            if (val.length === 1) {
                this.form.IdProgramacion = val[0].IdProgramacion
                this.changeProgramacion()
            }
        }
    },

    mounted() {
        this.getMetaCita()
    },

    computed: {
        programacionesComp() {
            if (!this.form.Fecha) return this.programaciones;
            return this.programaciones.filter(x => x.Fecha == this.form.Fecha)
        },
        consultorioComp() {
            let consultorios = this.servicios;
            if (this.form.IdMedico) {
                consultorios = this.servicios.filter(srv => Object.values(srv.IdMedicos).includes(this.form.IdMedico));
            }
            if (this.form.IdEspecialidad) {
                let especialidad = this.especialidades.find(x => x.value == this.form.IdEspecialidad)
                consultorios = consultorios.filter(srv => especialidad.value == srv.IdEspecialidad)
            }
            if (this.form.Fecha) {
                let idsFecha = this.programacionesComp.map(x => x.IdServicio);
                idsFecha = [...new Set(idsFecha)];
                consultorios = consultorios.filter(srv => idsFecha.includes(srv.IdServicio))
            }
            return consultorios;
        },
        medicosComp: {
            get() {
                let medicos = this.medicos;
                if (!this.form.IdServicio) {
                    medicos = this.medicoslist;
                }

                if (this.form.IdEspecialidad) {
                    let especialidad = this.especialidades.find(x => x.value == this.form.IdEspecialidad);
                    medicos = medicos.filter(medico => especialidad.IdMedicos.includes(medico.IdMedico));
                }

                if (this.form.Fecha && this.programacionesByServicio.length > 0) {
                    let idsFecha = this.programacionesByServicio.filter(x => x.Fecha == this.form.Fecha).map(x => x.IdMedico);
                    idsFecha = [...new Set(idsFecha)];
                    return medicos.filter(medico => idsFecha.includes(medico.IdMedico));
                }

                return medicos;
            },
            set(newValue) {
                this.medicos = newValue;
            }
        },

        programacionesFiltradas() {
            let temp = this.programaciones.filter((x) => (
                (this.form.IdMedico ? x.IdMedico == this.form.IdMedico : this.medicosComp.map(x => x.IdMedico).includes(x.IdMedico))
                && (this.form.IdServicio !== null ? x.IdServicio == this.form.IdServicio : true)
            ));
            if (this.form.Fecha) {
                return temp.filter(x => x.Fecha == this.form.Fecha)
            }
            return temp;
        },

        programacionesFiltradasWithoutFecha() {
            let medicos = this.medicos;
            if (this.form.IdEspecialidad) {
                let especialidad = this.especialidades.find(x => x.value == this.form.IdEspecialidad)
                medicos = medicos.filter(medico => especialidad.IdMedicos.includes(medico.IdMedico))
            }
            let temp = this.programaciones.filter((x) => (
                (this.form.IdMedico ? x.IdMedico == this.form.IdMedico : medicos.map(x => x.IdMedico).includes(x.IdMedico))
                && (this.form.IdServicio !== null ? x.IdServicio == this.form.IdServicio : true)
            ));
            return temp;
        },

        fechasProgramadas() {
            return this.programacionesFiltradasWithoutFecha.map(x => this.$moment(x.Fecha).format('YYYY-MM-DD'))
        },

        programacion() {
            if (!this.form.IdProgramacion) return null;
            return this.programacionesFiltradas.find(x => x.IdProgramacion == this.form.IdProgramacion)
        },

    },

    methods: {
        clear() {
            this.form.reset()
            this.form.clear()
            this.changePeriodo()
            this.$refs.CitaCupos.clear()

        },
        async handleCita() {
            this.$refs.CitaCupos.clear()
            if (!this.form.IdProgramacion) return;
            await this.$refs.CitaCupos.getCitas(this.form.IdProgramacion)
        },

        changePeriodo() {
            this.programaciones = []
            this.servicios = []
            this.medicos = []
            this.form.IdEspecialidad = null
            this.changeEspecialidad()
            this.getMetaCita()
        },
        async changeEspecialidad() {
            //this.medicos = this.medicoslist; // agregado
            this.medicosComp = this.medicoslist // agregado
            console.log('medicos::'+JSON.stringify(this.medicosComp));
            this.form.IdMedico = null
            this.programaciones = []
            this.programacionesByServicio = []
            await this.changeMedico()
            if (!this.form.IdEspecialidad) return;
            await this.getProgramaciones()
            this.programacionesByServicio = this.programaciones
        },

        async changeConsultorio2(){
            //console.log('medicos::'+JSON.stringify(this.medicos));
            //await this.changeMedico()
            this.form.IdProgramacion = null
            this.form.Fecha = null
            this.$refs.CitaCupos.clear()
            if (this.programacionesByServicio.length === 0) {
                //await this.getProgramaciones()
            } else {
                this.programaciones = this.programacionesByServicio.filter(x => x.IdServicio == this.form.IdServicio)
                const uniqueIdMedicos = [...new Set(this.programaciones.map(item => item.IdMedico))];
                console.log('data medicos::'+JSON.stringify(uniqueIdMedicos));
                this.medicos = this.medicoslist.filter(medico => uniqueIdMedicos.includes(medico.IdMedico))
                if(!this.form.IdMedico)
                    this.form.IdMedico = uniqueIdMedicos[0]

            }
        },
        async changeMedico() {
            //this.form.IdServicio = null //comentado
            if (!this.form.IdMedico){
                this.form.IdServicio = null
                this.form.IdProgramacion = null
                this.form.Fecha = null
            }
            await this.changeConsultorio()
            if (!this.form.IdMedico && this.programacionesByServicio.length != 0) {
                this.programaciones = this.programacionesByServicio;
            }
            if (!this.form.IdMedico) return;
            if (this.programacionesByServicio.length === 0) {
                await this.getProgramaciones()
            } else {
                this.programaciones = this.programacionesByServicio.filter(x => x.IdMedico == this.form.IdMedico)
            }
        },
        async changeConsultorio() {
            console.log('cambio consultorio');
            this.form.IdProgramacion = null
            await this.changeProgramacion();
            if (!this.form.IdServicio) return;
        },
        async changeProgramacion() {
            this.$refs.CitaCupos.clear()
            if (!this.form.IdProgramacion) return;
            // this.$refs.CitaCupos.getCitas(this.form.IdProgramacion)
            await this.handleCita()

            const $progSeleccionada       = this.programaciones.find(programacion => programacion.IdProgramacion == this.form.IdProgramacion)
            //this.form.medicos = this.medicoslist
            this.form.IdMedico      = $progSeleccionada.IdMedico
            this.form.IdServicio    = $progSeleccionada.IdServicio
            //console.log('Prog::'+JSON.stringify(this.programaciones))
            //console.log('Prog select::'+this.form.IdProgramacion);
        },

        async getMetaCita() {
            try {
                const params = {
                    service: 'getMetaCita',
                    periodo: this.form.Periodo,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.medicos = data.data.medicos.sort((a, b) => a.ApellidosNombres.localeCompare(b.ApellidosNombres))
                this.medicoslist = this.medicos
                this.servicios = data.data.servicios
                this.especialidades = data.data.especialidades
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar meta de citas')
            }
        },

        async getCitaByCuenta() {
            if (!this.form.IdCuenta) return;
            let cuenta = this.form.IdCuenta;
            let periodo = this.form.Periodo;
            this.form.reset()
            this.form.clear()
            this.$refs.CitaCupos.clear()
            this.form.IdCuenta = cuenta;
            this.form.Periodo = periodo;
            try {
                const params = {
                    service: 'getCitaByCuenta',
                    idCuenta: this.form.IdCuenta,
                    periodo: this.form.Periodo,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.form.Periodo = data.periodo || this.form.Periodo;
                this.form.IdMedico = data.IdMedico;
                await this.changeMedico();
                this.form.IdProgramacion = data.IdProgramacion;
                await this.changeProgramacion();
                this.form.programacion = data.Programacion;
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar meta de citas')
            }
        },

        async getProgramaciones() {
            if (!this.form.IdEspecialidad && !this.form.IdMedico) return;
            try {
                // let value = this.form.IdMedico ? this.form.IdMedico : this.medicosComp.map(x => x.IdMedico);
                const params = {
                    service: 'getProgramaciones',
                    IdMedico: this.form.IdMedico,
                    periodo: this.form.Periodo,
                    IdEspecialidad: this.form.IdEspecialidad
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.programaciones = data.data.programaciones.map(item => {
                    item.Fecha = this.$moment(item.Fecha).format('YYYY-MM-DD')
                    return item
                })
                //console.log('getProgramaciones::'+JSON.stringify(this.programaciones));
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar las programaciones')
            }
        },

        async refreshProgramacion() {
            try {
                const params = {
                    service: 'getProgramacion',
                    IdProgramacion: this.form.IdProgramacion,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.programaciones = this.programaciones.map(item => {
                    if (item.IdProgramacion == data.data.programacion.IdProgramacion) {
                        item = data.data.programacion
                        item.Fecha = this.$moment(item.Fecha).format('YYYY-MM-DD')
                    }
                    return item
                })
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar las programaciones')
            }
        },

        async submitedCitas() {
            await this.refreshProgramacion()
            this.$refs.CitaCupos.getCitas(this.form.IdProgramacion)
        },
        async updateCupo(cita, accion) {
            if (cita['EsCitaAdicional']) { // si es cita adicional vuelvo a recargar todo
                await this.submitedCitas()
                return false
            }
            const indice = this.programaciones.findIndex(prog => prog.IdProgramacion == cita.IdProgramacion)
            if (indice >= 0) {
                if (accion == 'create') {
                    this.programaciones[indice].CuposFreeCount = parseInt(this.programaciones[indice].CuposFreeCount) - 1
                    this.programaciones[indice].CitasCount = parseInt(this.programaciones[indice].CitasCount) + 1
                } else if (accion == 'delete') {
                    this.programaciones[indice].CuposFreeCount = parseInt(this.programaciones[indice].CuposFreeCount) + 1
                    this.programaciones[indice].CitasCount = parseInt(this.programaciones[indice].CitasCount) - 1
                }
            }
        },
        // clearProgramaciones() {
        //     this.programaciones = []
        //     this.form.IdProgramacion = null
        // },
        // clearMedico() {
        //     this.form.IdMedico = null
        //     this.$refs.CitaCupos.clear()
        //     // this.getProgramaciones()
        //     // this.clearProgramaciones()
        // },
        // clearEspecialidad() {
        //     this.form.IdEspecialidad = null
        //     this.form.IdServicio = null
        //     this.programacionesByServicio = []
        //     this.clearMedico()
        //     this.clearProgramaciones()
        // },

    }
}
</script>
<style scoped>

.custom-scroll {
    height: calc(50vh - 96px);
    overflow-y: auto;
}
</style>
