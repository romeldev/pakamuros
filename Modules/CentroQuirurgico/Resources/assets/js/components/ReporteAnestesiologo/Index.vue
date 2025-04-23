<template>
    <v-card outlined>
        <!--   <v-card-title>
            {{ title }}
        </v-card-title> -->
        <v-card-title class="pa-4 rounded-lg custom-sheet" elevation="15" style="background-color: #f0e47a;">
            <v-row align="center">
                <v-col cols="11" class="text-center">
                    <span class="text-h6 font-weight-bold">REPORTE ANESTESIOLÓGICO</span>
                </v-col>
                <v-col cols="1" class="d-flex justify-end">
                    <Recetas ref="Recetas" :form="form" :IdCuenta="atencion.IdCuenta" formKey="Recetas" />
                    <!-- <SignoVital ref="SignoVital" /> -->
                    <Monitoreo ref="Monitoreo" />
                </v-col>
            </v-row>
        </v-card-title>
        <v-divider class="my-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-sheet class="pa-4 rounded-lg" elevation="2"
                        style="border: 15px solid #E0E0E0; background-color: white;">
                        <v-row align="center">
                            <!-- Diagnóstico Pre SOP -->
                            <v-col cols="12" sm="12">
                                <v-sheet class="pa-2 rounded-md text-h6" elevation="2"
                                    style="background-color: #E0E0E0; font-family: Roboto, sans-serif;">
                                    PRE OPERATORIO
                                </v-sheet>
                                <v-divider class="mt-2"></v-divider>
                            </v-col>
                            <v-col cols="12 " class="pt-0">
                                <!-- <PreOperatoerio :form="form" :IdCuenta="atencion.IdCuenta" :programacionCqx="programacionCqx" formKey="PreOperatoerio" /> -->

                                <PreOperatoerio v-if="programacionCqx" :form="form" :IdCuenta="atencion.IdCuenta"
                                    :programacionCqx="programacionCqx" formKey="PreOperatoerio" />

                                <div class="red--text text-caption ml-3" v-if="form.errors.has('PreOperatoerio')"
                                    v-html="form.errors.get('PreOperatoerio')"></div>
                            </v-col>
                            <v-col cols="12" class="pt-0">
                                <TriajeEvolucion :triaje="signosVitales" />
                            </v-col>
                        </v-row>
                    </v-sheet>
                </v-col>
                <v-col cols="12">
                    <v-sheet class="pa-4 rounded-lg" elevation="2"
                        style="border: 15px solid #fffce2; background-color: white;">
                        <v-row align="center">
                            <v-card-text class="pt-3 pa-0">
                                <!-- Diagnóstico Pre SOP BFE3CE -->
                                <!-- <v-col cols="12" sm="12">
                                    <v-sheet class="pa-2 rounded-md text-h6" elevation="2"
                                        style="background-color: #fff7b1; font-family: Roboto, sans-serif;">
                                        POST OPERATORIO
                                    </v-sheet>
                                </v-col> -->
                                <v-col cols="12" sm="12">
                                    <v-tabs v-model="tab" background-color="#fff7b1" dark class="pa-0">
                                        <!-- Tab 1:  -->
                                        <!-- <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="grey--text">NOTA DE INGRESO</span>
                                            </div>
                                        </v-tab> -->
                                        <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="text-h6 font-weight-bold" style="color: black;"> POST OPERATORIO</span>
                                            </div>
                                        </v-tab>
                                    </v-tabs>
                                </v-col>
                                <!-- Contenido de las pestañas -->
                                <v-tabs-items v-model="tab">
                                    <!-- Contenido Tab 1: Resumen -->
                                    <!-- <v-tab-item>
                                        <v-card-text>
                                            <v-row dense>
                                                <v-row>
                                                    <v-col cols="12 ">
                                                            <NotaIngreso :form="form" formKey="NotaIngreso" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('NotaIngreso')"
                                                                v-html="form.errors.get('NotaIngreso')"></div>
                                                        </v-col>
                                                </v-row>
                                            </v-row>
                                        </v-card-text>
                                    </v-tab-item> -->
                                    <!-- Contenido de las pestañas -->
                                    <!-- Contenido Tab 1: Resumen -->
                                    <v-tab-item>
                                        <v-card-text>
                                            <v-row dense>
                                                <v-col cols="12" sm="6">
                                                    <NotaIngreso formKey="NotaIngreso" />
                                                </v-col>
                                                <v-col cols="12" sm="6">
                                                    <ReporteAnestesiologoList v-if="programacionCqx"
                                                        :programacionCqx="programacionCqx"
                                                        formKey="ReporteAnestesiologoList" />
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-tab-item>
                                </v-tabs-items>

                            </v-card-text>
                        </v-row>
                    </v-sheet>
                </v-col>
            </v-row>
            <v-row>
            </v-row>
        </v-card-text>
        <v-divider class="my-0"></v-divider>
    </v-card>
</template>

<script>
import PreOperatoerio from '../ReporteAnestesiologo/PreOperatorio.vue'
import Monitoreo from './Monitoreo.vue'
import Recetas from '../../components/ReporteAnestesiologo/RecetasMed.vue'
import TriajeEvolucion from '../../../../../../Emergencia/Resources/assets/js/components/Evolucion/TriajeEvolucion.vue'
import NotaIngreso from '../../views/atencion/notas.vue'
//import NotaIngreso from '../NotaEnfermeria/NotaEnfermeriaList.vue'

import ReporteAnestesiologoList from '../Anestesiologo/Index.vue'
import { mapState, mapGetters } from 'vuex'
import { watch } from "vue";

export default {
    props: {
        atencion: {
            type: Object,
            required: true,
        },


    },
    components: {
        PreOperatoerio,
        Recetas,
        TriajeEvolucion,
        Monitoreo,
        ReporteAnestesiologoList,
        NotaIngreso


    },

    data() {
        return {
            title: 'Reporte Anestesiólogo',
            apiResource: '/cqx/reporte-anestesiologo',
            saving: false,
            estanciasX: [],
            tabdos: 0,
            tabtres: 0,
            tab: 0, // Inicia en la primera pestaña
            programacionCqx: null,

            form: new Form({
                IdReporteAnestesiologo: null,
                IdProgramacion: null,

            }),
        }
    },
    mounted() {
        //   console.log("🆔 atencion:", this.atencion);

        this.$nextTick(() => {
            console.log('anestesiologopadre', this.atencion);
            if(this.atencion.AtencionPrevia === null){
                  this.programacionCqx = this.atencion.ProgramacionCqx
            }
             this.programacionCqx = this.atencion.AtencionPrevia.ProgramacionCqx
            console.log('🌐 Evaluando programacionCqx:', this.programacionCqx); // <--- esto lo fuerza
        });
    },
    computed: {
        ...mapState({
            reporteAnestesiologo: state => state.cqx.atencion.reporteAnestesiologo,
            //  programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            medicos: state => state.repo.maestras.medicos,

            tiposAnestesia: state => state.cqx.meta.tiposAnestesia,
            destinosPaciente: state => state.cqx.meta.destinosPaciente,
            servicios: state => state.repo.maestras.servicios,
            evoluciones: (state) => state.cqx.atencion.evoluciones,

            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            readonly() {
                return ['delete', 'show'].includes(this.action)
            }

        }),

        evolucion() {
            return this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
        },

        diagnosticos() {
            return this.evolucion.Diagnosticos || []
        },

        ...mapGetters({
            evolucionActual: 'cqx/atencion/GET_EVOLUCION_ACTUAL',
        }),

        signosVitales() {
         //   console.log("🔁 Usando evolución actual:", this.evolucionActual);
            return this.evolucionActual?.SignoVital || null;
        },


        serviciosHos() {
            return this.servicios.filter(x => x.IdTipoServicio == 3)
        },
        _estancias() {
            if (this.emerHosp) {
                this.estanciasX = this.estanciasX || []; // Si es undefined, lo inicializa como un array vacío
                this.estanciasX.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia);
            }
            return (this.estanciasX || []).filter(estancia => estancia.TieneSignos > 0);
        },

    },

    watch: {
        'reporteAnestesiologo': {
            handler(value) {
                if (value?.IdReporteAnestesiologo) {
                    let reporte = JSON.parse(JSON.stringify(value))
                    reporte.InicioAnestesia = this.$moment(reporte.InicioAnestesia).format('YYYY-MM-DDTHH:mm')
                    reporte.FinAnestesia = this.$moment(reporte.FinAnestesia).format('YYYY-MM-DDTHH:mm')
                    reporte.InicioCirugia = this.$moment(reporte.InicioCirugia).format('YYYY-MM-DDTHH:mm')
                    reporte.FinCirugia = this.$moment(reporte.FinCirugia).format('YYYY-MM-DDTHH:mm')
                    this.form.fill(reporte)
                } else {
                    this.form.reset()
                    this.form.IdProgramacion = this.programacion.IdProgramacion
                    this.form.InicioAnestesia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                    this.form.FinAnestesia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                    this.form.InicioCirugia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                    this.form.FinCirugia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                }
            },
            immediate: true
        }
    },


    methods: {

        goReport() {
            const url = `${this.apiResource}/${this.form.IdReporteAnestesiologo}/report`
            window.open(url, '_blank')
        },

        changeUltimoAnestEnSala(value) {
            if (value === true) {
                let IdEmpleado = this.$user().IdEmpleado
                // IdEmpleado = 4526
                const medico = this.medicos.find(x => x.IdEmpleado == IdEmpleado)
                if (medico) {
                    this.form.IdUltimoAnestesiologo = medico.IdEmpleado
                } else {
                    this.$nextTick(() => {
                        this.form.UltimoAnestEnSala = false
                    })
                    this.$toast('warning', 'No se encontro su usuario en el listado de médicos')
                }
            }
        },

        navigateTo(name) {
            const routeName = `emer.atencion.evolucion.${name}`

            const currentRoute = this.$router.currentRoute
            // Comprueba si la ruta a la que intentas navegar es diferente de la ruta actual
            if (currentRoute.name !== routeName) {
                // Utiliza router.replace en lugar de router.push
                this.$router.replace({ name: routeName })
            }
        },

        deleteUploadGrafica() {
            this.form.Grafica = null
        },

        openUploadGrafica() {
            const input = document.createElement('input')
            input.type = 'file'
            input.style.display = 'none'
            input.accept = 'image/*'

            document.body.appendChild(input)
            input.click()

            const vm = this
            input.onchange = (e) => {
                const file = e.target.files[0]
                var reader = new FileReader();
                reader.onload = function (event) {
                    const contenidoBase64 = event.target.result;
                    vm.form.Grafica = contenidoBase64
                    document.body.removeChild(input);
                };
                reader.readAsDataURL(file);
            }

        },

        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion
            try {
                this.saving = true
                const { data } = await this.form.post(`${this.apiResource}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_ANESTESIOLOGO', data.data)
                this.$toast('success', 'Reporte anestesiólogo guardado correctamente');

                //guardo en ls
                const datos = {
                    InicioAnestesia: this.form.InicioAnestesia,
                    FinAnestesia: this.form.FinAnestesia,
                    InicioCirugia: this.form.InicioCirugia,
                    FinCirugia: this.form.FinCirugia
                };
                localStorage.setItem('datosCirugia', JSON.stringify(datos));


            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        },

        async onUpdate() {
            try {
                this.saving = true
                const { data } = await this.form.put(`${this.apiResource}/${this.form.IdReporteAnestesiologo}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_ANESTESIOLOGO', data.data)
                this.$toast('success', 'Reporte anestesiólogo actualizado correctamente');

                const datos = {
                    InicioAnestesia: this.form.InicioAnestesia,
                    FinAnestesia: this.form.FinAnestesia,
                    InicioCirugia: this.form.InicioCirugia,
                    FinCirugia: this.form.FinCirugia
                };
                localStorage.setItem('datosCirugia', JSON.stringify(datos));

            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style scoped>
.custom-switch {
    margin-top: 0px;
}

.custom-switch>>>label {
    margin-bottom: 0px;
}
</style>
