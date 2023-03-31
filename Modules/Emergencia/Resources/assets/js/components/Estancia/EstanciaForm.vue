<template>
    <v-dialog v-model="dialog" width="500" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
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
                    <!-- FechaHoraRecepcion -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Recepcion"
                            v-model="form.FechaHoraRecepcion"
                            hide-details="auto"
                            :error="form.errors.has('FechaHoraRecepcion')"
                            :error-messages="form.errors.get('FechaHoraRecepcion')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>

                    <!-- IdMedicoEnvia -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            :label="`Medico Ordena ${form.IdMedicoEnvia||''}`"
                            v-model="form.MedicoEnvia"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoEnvia')"
                            :error-messages="form.errors.get('IdMedicoEnvia')"
                            readonly
                        >
                            <template slot="append" v-if="!readonly">
                                <BuscadorMedico btnText="" btnIcon @click:row="handleBuscadorMedico"/>
                            </template>
                        </v-text-field>
                    </v-col>

                    <!-- IdServicio -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="serviciosEmergencia"
                            :label="`Servicio Recibe ${form.IdServicio||''}`"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            :error="form.errors.has('IdServicio')"
                            :error-messages="form.errors.get('IdServicio')"
                            @change="changeServicio()"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdDiagnostico -->
                    <v-col cols="12">
                        <v-textarea dense rows="1" outlined
                            label="Diagnostico"
                            :value="form.IdDiagnostico? `${form.CodigoDiagnostico} - ${form.Diagnostico}`: ''"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            :append-icon="readonly?'':'mdi-magnify'"
                            @click:append="showBuscardorDiagnostico=true"
                            readonly
                            v-if="showBuscardorDiagnostico==false"
                        ></v-textarea>
                        <BuscadorDiagnostico v-else showBtnClose
                            ref="BuscadorDiagnostico"
                            @selected="handleBuscarDiagnostico"
                            @onClose="showBuscardorDiagnostico=false"
                        />
                    </v-col>

                    <v-col class="12 pb-0" v-if="form.errors.has('evoluciones')">
                        <ErrorMessage :message="form.errors.get('evoluciones')" />
                    </v-col>

                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Aceptar</v-btn>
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

import { mapState } from 'vuex'
export default {
    data() {
        return {
            icon: 'mdi-swap-horizontal',
            title: 'DERIVACION DE SERVICIO',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdEstanciaHospitalaria: null,
                IdAtencion: null,
                IdMedicoEnvia: null,
                MedicoEnvia: null,
                IdServicio: null,
                IdMedicoRecibe: null,
                IdDiagnostico: null,

                Diagnostico: null,
                CodigoDiagnostico: null,
                IdCama: null, //solo para opcion recibir
                EsObservacionEmergencia: false,

            }),

            metaLoaded: false,
            index: null,
            action: null,

            IdServicioEnvio: null,

            showBuscardorDiagnostico: false
        }
    },

    mounted() {

    },

    computed: {
        readonly() {
            return this.action != 'create'
        },

        ...mapState({
            medicos: (state) => state.repo.maestras.medicos,
            servicios: (state) => state.repo.maestras.servicios,
        }),

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio==2)
        },

        medicosEmergencia() {
            const IdServiciosPorTipo = this.serviciosEmergencia.map(servicio => servicio.IdServicio)

            return this.medicos.filter(medico => {
                return medico.Servicios.some( IdServicio => IdServiciosPorTipo.includes(IdServicio))
            })
        },

        medicosReciben() {
            return this.medicosEmergencia.filter(medico => {
                return medico.Servicios.includes(this.form.IdServicio)
            })
        }
    },

    methods: {

        handleBuscadorMedico(medico){
            this.form.IdMedicoEnvia = medico.IdMedico
            this.form.MedicoEnvia = medico.ApellidosNombres
        },

        handleBuscarDiagnostico({item}) {
            // console.log('handleBuscarDiagnostico', data)
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Diagnostico = item.Descripcion
            this.form.CodigoDiagnostico = item.Codigo
            this.showBuscardorDiagnostico = false
        },

        changeServicio() {
            this.form.IdMedicoRecibe = null
        },

        async openForm({action='create', item=null, index=null, config}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(action!='create'){
                this.form.fill(item)
                this.form.FechaHoraRecepcion = this.$moment(item.FechaHoraOcupacion).format('YYYY-MM-DDTHH:mm')
            }else{
                this.form.IdAtencion = config.IdAtencion
                this.form.FechaHoraRecepcion = this.$moment().format('YYYY-MM-DDTHH:mm')
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null,
            this.item = null,
            this.index = null,
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/estancias`: `/emergencia/estancias/${this.form.IdEstanciaHospitalaria}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Derivacion registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Derivacion actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Derivacion eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>
