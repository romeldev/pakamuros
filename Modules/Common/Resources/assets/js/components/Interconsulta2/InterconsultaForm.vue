<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- FechaSolicitud -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Solicitud"
                            v-model="form.FechaSolicitud"
                            hide-details="auto"
                            :error="form.errors.has('FechaSolicitud')"
                            :error-messages="form.errors.get('FechaSolicitud')"
                        ></v-text-field>
                    </v-col>

                    <!-- IdEspecialidadSolicitada -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="especialidades"
                            label="Especialidad Solicitada"
                            v-model="form.IdEspecialidadSolicitada"
                            hide-details="auto"
                            :error="form.errors.has('IdEspecialidadSolicitada')"
                            :error-messages="form.errors.get('IdEspecialidadSolicitada')"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdMotivoInterconsulta -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="meta.motivosInterconsulta"
                            label="Motivo de Interconsulta"
                            v-model="form.IdMotivoInterconsulta"
                            hide-details="auto"
                            :error="form.errors.has('IdMotivoInterconsulta')"
                            :error-messages="form.errors.get('IdMotivoInterconsulta')"
                        ></v-select>
                    </v-col>

                    <!-- Resumen -->
                    <v-col cols="12">
                        <v-textarea dense rows="3" outlined
                            label="Resumen"
                            v-model="form.Resumen"
                            hide-details="auto"
                            :error="form.errors.has('Resumen')"
                            :error-messages="form.errors.get('Resumen')"
                        ></v-textarea>
                    </v-col>

                    <v-col cols="12">
                           <v-card outlined>
                                <v-card-text>
                                    <v-select dense outlined
                                        :items="diagnosticos"
                                        item-value="IdDiagnostico"
                                        :item-text="x => `${x.Codigo} - ${x.Diagnostico}`"
                                        placeholder="Buscar"
                                        hide-details="auto"
                                        return-object
                                        ref="SelectDx"
                                        @change="hanldeSelectDx"
                                    ></v-select>
                                </v-card-text>

                                <v-data-table dense
                                    :headers="dxHeaders"
                                    :items="form.Diagnosticos.filter(x => x.Tipo==1)"
                                    disable-filtering
                                    disable-pagination
                                    disable-sort
                                    hide-default-footer
                                >
                                    <template v-slot:[`item.actions`]="{ item, index }" >
                                        <v-btn @click="removeDx(item, index)" icon small>
                                            <v-icon small>mdi-delete</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                                <error-message :message="form.errors.get(`Diagnosticos`)"></error-message>
                            </v-card>
                    </v-col>

                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Remover
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import {mapState}  from 'vuex'

export default {
    props: {
        diagnosticos: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-handshake',
            title: 'INTERCONSULTA - SOLICITUD',
            apiResource: '/common/interconsultas',
            dialog: false,
            saving: false,
            form: new Form({
                IdInterconsulta: null,
                IdEvolucion: null,

                IdAtencion: null,
                IdPaciente: null,
                IdServicio: null,
                FechaSolicitud: null,

                IdMedicoSolicitante: null,
                IdEspecialidadSolicitante: null,

                IdEspecialidadSolicitada: null,
                Resumen: null,
                IdMotivoInterconsulta: null,
                Diagnosticos: [],
            }),

            action: null,
            itemIndex: null,

            meta: {
                motivosInterconsulta: [],
                subclasificacionesDx: [],
            },

            loadingMeta: false,
            loadedMeta: false,


            especialidadesProgramadas: [],
            loadingEspecialidadesProgramadas: false,

            dxHeaders: [
                { value: 'CodigoDiagnostico', text: 'CODIGO' },
                { value: 'Diagnostico', text: 'DIAGNOSTICO' },
                { value: 'Tipo', text: 'TIPO', align: 'center', width: 120 },
                { value: 'actions', text: '' },
            ],
        }
    },

    computed: {
        readonly() {
            return this.action == 'delete'
        },

        ...mapState({
            especialidades: state => state.repo.maestras.especialidades,

            medicos: state => state.repo.maestras.medicos,

            motivosInterconsulta: state => state.repo.maestras.motivosInterconsulta,

            subClasificacionesDx: state => state.repo.maestras.subClasificacionesDx,
        }),


        especialidadesInterconsulta() {
            return this.especialidades.filter(especialidad => especialidad.MedicoNoMedico == 1)
        },

        medicosDelServicio() {
            return this.medicos.filter(medico => medico.Servicios.includes(this.form.IdServicio))
        },

        medicosEspecialidadSolicitante() {
            return this.medicos.filter(medico => medico.Especialidades.includes(this.form.IdEspecialidadSolicitante))
        },
    },

    methods: {

        hanldeSelectDx(data) {
            this.$refs.SelectDx?.reset()

            const item = this.form.Diagnosticos.find(x => x.IdDiagnostico==data.IdDiagnostico && x.Tipo==1)

            if(item) {
                this.$toast('warning', `El diagnostico ${item.CodigoDiagnostico} ya se encuentra agregado`)
                return
            }

            this.form.Diagnosticos.push({
                IdDiagnostico: data.IdDiagnostico,
                CodigoDiagnostico: data.Codigo,
                Diagnostico: data.Diagnostico,
                Tipo: 1,
            })
        },

        removeDx(item){
            const index = this.form.Diagnosticos.findIndex(x => x.IdDiagnostico==item.IdDiagnostico && x.Tipo==1)
            this.form.Diagnosticos.splice(index, 1)
        },

        openForm({action, item=null, index=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.itemIndex = index

            const itemTmp = JSON.parse(JSON.stringify(item));

            if(!this.loadedMeta) this.getMeta()

            if(action=='create'){
                this.form.IdEvolucion = itemTmp.IdEvolucion
                this.form.IdAtencion = itemTmp.IdAtencion
                this.form.IdPaciente = itemTmp.IdPaciente
                this.form.IdServicio = itemTmp.IdServicio
                this.form.IdMedicoSolicitante = itemTmp.IdMedicoSolicitante
                this.form.IdEspecialidadSolicitante = itemTmp.IdEspecialidadSolicitante
                this.form.FechaSolicitud = this.$moment().format('YYYY-MM-DDTHH:mm')
            }else {
                itemTmp.FechaSolicitud = this.$moment(itemTmp.FechaSolicitud).format('YYYY-MM-DDTHH:mm'),
                this.form.fill(itemTmp)
            }
            // this.getEspecialidadesProgramadas()
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
            this.itemIndex = null
            this.especialidadesProgramadas = []
        },

        handleSelectDiagnostico(item) {
            // console.log('handleSelectDiagnostico', item)
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.CodigoCIE10.trim()
            this.form.Diagnostico = item.Descripcion
            this.form.Tipo = 1 // Diagnosticos de solicitud
            this.$refs.BuscarDiagnostico.closeForm()
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaInterconsultaSolicitudForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdInterconsulta}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Interconsulta registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Interconsulta actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Interconsulta eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getEspecialidadesProgramadas() {
            try {
                this.especialidadesProgramadas = []
                this.loadingEspecialidadesProgramadas = true
                const params = {
                    fecha: this.$moment(this.form.FechaSolicitud).format('YYYY-MM-DD')
                }
                const {data} = await axios.get('/emergencia/interconsultas/especialidades/programadas', {params})

                this.especialidadesProgramadas = data.data.map(item => {
                    return {
                        ...item,
                        disabled: item.Interconsultas == 4
                    }
                })
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'No se pudo consultar las especialidades programadas')
            } finally {
                this.loadingEspecialidadesProgramadas = false
            }
        },
    }
}
</script>

<style>

</style>
