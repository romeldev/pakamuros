<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent>
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- INFO -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>
                                INFORMACION GENERAL
                            </v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                    <!-- tipo_servicio_id -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="tipo_servicios"
                                            label="Tipo Servicio"
                                            v-model="form.tipo_servicio_id"
                                            hide-details="auto"
                                            :error="form.errors.has('tipo_servicio_id')"
                                            :error-messages="form.errors.get('tipo_servicio_id')"
                                            :loading="loadingTipoServicios"
                                            @change="changeTipoServicio"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- servicio_id -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="servicios"
                                            label="Servicio"
                                            v-model="form.servicio_id"
                                            hide-details="auto"
                                            :error="form.errors.has('servicio_id')"
                                            :error-messages="form.errors.get('servicio_id')"
                                            :loading="loadingServicios"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- medico_id -->
                                    <v-col cols="12" sm="6">
                                        <v-autocomplete dense
                                            :items="medicos"
                                            label="Empleado"
                                            v-model="form.medico_id"
                                            hide-details="auto"
                                            :error="form.errors.has('medico_id')"
                                            :error-messages="form.errors.get('medico_id')"
                                        ></v-autocomplete>
                                    </v-col>
                                    <!-- paciente_id -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense
                                            label="Paciente"
                                            v-model="form.paciente_id"
                                            hide-details="auto"
                                            :error="form.errors.has('paciente_id')"
                                            :error-messages="form.errors.get('paciente_id')"
                                            append-icon="mdi-magnify"
                                        ></v-text-field>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="py-2">
                                SIGNOS VITALES
                            </v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                    <!-- sv_presion -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Presion"
                                            v-model="form.sv_presion"
                                            hide-details="auto"
                                            :error="form.errors.has('sv_presion')"
                                            :error-messages="form.errors.get('sv_presion')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- sv_temp -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Temperatura"
                                            v-model="form.sv_temp"
                                            hide-details="auto"
                                            :error="form.errors.has('sv_temp')"
                                            :error-messages="form.errors.get('sv_temp')"
                                            suffix="°C"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- sv_peso -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Peso"
                                            v-model="form.sv_peso"
                                            hide-details="auto"
                                            :error="form.errors.has('sv_peso')"
                                            :error-messages="form.errors.get('sv_peso')"
                                            suffix="Kg"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- sv_talla -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Talla"
                                            v-model="form.sv_talla"
                                            hide-details="auto"
                                            :error="form.errors.has('sv_talla')"
                                            :error-messages="form.errors.get('sv_talla')"
                                            suffix="cm"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- sv_pulso -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Pulso"
                                            v-model="form.sv_pulso"
                                            hide-details="auto"
                                            :error="form.errors.has('sv_pulso')"
                                            :error-messages="form.errors.get('sv_pulso')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- sv_sato2 -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="SATO2"
                                            v-model="form.sv_sato2"
                                            hide-details="auto"
                                            :error="form.errors.has('sv_sato2')"
                                            :error-messages="form.errors.get('sv_sato2')"
                                            suffix="%"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- sv_fc -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="FR"
                                            v-model="form.sv_fc"
                                            hide-details="auto"
                                            :error="form.errors.has('sv_fc')"
                                            :error-messages="form.errors.get('sv_fc')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- fc -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="FC"
                                            v-model="form.fc"
                                            hide-details="auto"
                                            :error="form.errors.has('fc')"
                                            :error-messages="form.errors.get('fc')"
                                        ></v-text-field>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-stethoscope',
            title: 'TRIAJE',
            dialog: true,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                id: null,

                tipo_servicio_id: null, // 2:   emergencia
                servicio_id: null,    // 299: triaje emergencia
                empleado_id: null,
                paciente_id: null,
                atencion_id: null,
                visita_id: null,

                //SIGNOS VITALES
                sv_presion: null,
                sv_temp: null,
                sv_peso: null,
                sv_talla: null,
                sv_pulso: null,
                sv_sato2: null,
                sv_fc: null,
                sv_fr: null,

                // ANAMNESIS
                tipo: null,
                motivo_consulta: null,
                tiempo_enfermedad: null,
                relato: null,
                antecedentes: null,
                ef_general: null,
                ef_respiratorio: null,
                ef_ardiovascular: null,
                ef_abdomen: null,
                ef_neurologico: null,
                ef_genitorurinario: null,
                ef_locomotor: null,
                ef_otros: null,
                evolucion: null,
            }),

            servicios: [],
            medicos: [],
            tipo_servicios: [],
            
            loadingTipoServicios: false,
            loadingServicios: false,
            loadingMedicos: false,
            loadedTipoServicios: false,

            index: null,
            action: null,

            especialidadId: 3,
        }
    },

    mounted() {
        // this.getMedicosPorEspecialidad()
        // this.getMeta()

        this.openForm('create')
    },

    methods: {
        changeTipoServicio() {
            this.form.servicio_id = null
            this.form.medico_id = null
            this.getServiciosPorTipoServicio()
        },

        async openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(action!='create'){
                this.form.fill(item)
            }else{
                this.form.tipo_servicio_id = 2
                await this.getServiciosPorTipoServicio()
                this.form.servicio_id = 299

                const servicio = this.servicios.find(x => x.IdServicio==this.form.servicio_id)
                this.getMedicosPorEspecialidad(servicio.IdEspecialidad)
            }

            if(!this.loadedTipoServicios) this.getTipoServicios()
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null,
            this.item = null,
            this.index = null,
            this.dialog = false
        },

        async getTipoServicios() {
            try {
                this.loadingTipoServicios = true
                const params = { service: 'getTipoServicios' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.tipo_servicios = data.tipo_servicios
                this.loadedTipoServicios = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingTipoServicios = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/triajes`: `/emergencia/triajes/${this.form.id}`
                const {data} = await this.form.submit(method, url)
                return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnostico Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getServiciosPorTipoServicio() {
            try {
                this.loadingServicios = true
                this.medicosIngreso = []

                const params = {
                    service: 'getServiciosPorTipoServicio',
                    IdTipoServicio: this.form.tipo_servicio_id
                }
                const {data} = await this.form.get('/emergencia/common', {params})

                this.servicios = data.map( x => {
                    return {
                        ...x,
                        value: parseInt(x.IdServicio),
                        text: x.Nombre
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingServicios = false
            }
        },

        async getMedicosPorEspecialidad() {
            try {
                this.loadingMedicos = true
                this.medicosIngreso = []

                const params = {
                    service: 'getMedicosPorEspecialidad',
                    IdEspecialidad: this.especialidadId
                }
                const {data} = await this.form.get('/emergencia/common', {params})

                this.medicos = data.map( x => {
                    return {
                        ...x,
                        value: x.Empleado,
                        text: [x.ApellidoPaterno, x.ApellidoMaterno, x.Nombres].join(" ")
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMedicos = false
            }
        },
    }
}
</script>

<style>

</style>
