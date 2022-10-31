<template>
    <v-dialog v-model="dialog"
        width="900"
        scrollable
        fullscreen
    >
        <v-card outlined :loading="loading">
            <v-card-title>

                <v-row no-gutters>
                    <v-col cols="12" class="d-flex">
                        <v-icon left v-if="icon">{{icon}}</v-icon>
                        {{ title }}

                        <v-chip color="info" class="ml-3">
                            <v-icon left>mdi-account</v-icon>
                            {{ form.Paciente }}
                        </v-chip>
                        <v-spacer></v-spacer>
                        <v-btn icon @click="closeForm()">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>
                    <v-col cols="12" class="d-flex">
                        <span>Servicio: {{ form.Servicio }}</span>
                        <v-spacer></v-spacer>
                        <span>Medico: {{ form.Medico }}</span>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-divider class="mt-0"></v-divider>
            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <RecetaGeneral
                            icon="mdi-cube"
                            title="FARMACIA"
                            formKey="farmacia"
                            :form="form"
                            :headers="recetaHeadersFarmacia"
                            :diagnosticos="meta.diagnosticos"
                            :vias="meta.recetaVias"
                            :dosis="meta.recetaDosis"
                            :almacenes="meta.almacenes"
                            :puntos="puntos"
                        />
                    </v-col>

                    <v-col cols="12" md="6">
                        <v-row>
                            <v-col cols="12">
                                <RecetaGeneral
                                    icon="mdi-cube"
                                    title="RAYOS X"
                                    formKey="rayos"
                                    :form="form"
                                    :headers="recetaHeaders"
                                    :diagnosticos="meta.diagnosticos"
                                    :puntos="puntos"
                                />
                            </v-col>
                            <v-col cols="12">
                                <RecetaGeneral
                                    icon="mdi-cube"
                                    title="ECOGRAFIA OBSTETRICA"
                                    formKey="ecografiaO"
                                    :form="form"
                                    :headers="recetaHeaders"
                                    :diagnosticos="meta.diagnosticos"
                                    :puntos="puntos"
                                    :show-add-pack="false"
                                />
                            </v-col>
                            <v-col cols="12">
                                <RecetaGeneral
                                    icon="mdi-cube"
                                    title="ECOGRAFIA GENERAL"
                                    formKey="ecografiaG"
                                    :form="form"
                                    :headers="recetaHeaders"
                                    :diagnosticos="meta.diagnosticos"
                                    :puntos="puntos"
                                    :show-add-pack="false"
                                />
                            </v-col>
                            <v-col cols="12">
                                <RecetaGeneral
                                    icon="mdi-cube"
                                    title="TOMOGRAFIA"
                                    formKey="tomografia"
                                    :form="form"
                                    :headers="recetaHeaders"
                                    :diagnosticos="meta.diagnosticos"
                                    :puntos="puntos"
                                />
                            </v-col>
                        </v-row>
                    </v-col>

                    <v-col cols="12" md="6">
                        <v-row>
                            <v-col cols="12">
                                <RecetaGeneral
                                    icon="mdi-cube"
                                    title="PATOLOGIA"
                                    formKey="patologia"
                                    :form="form"
                                    :headers="recetaHeaders"
                                    :diagnosticos="meta.diagnosticos"
                                />
                            </v-col>
                            <v-col cols="12">
                                <RecetaGeneral
                                    icon="mdi-cube"
                                    title="ANATOMIA"
                                    formKey="anatomia"
                                    :form="form"
                                    :headers="recetaHeaders"
                                    :diagnosticos="meta.diagnosticos"
                                />
                            </v-col>
                            <v-col cols="12">
                                <RecetaGeneral
                                    icon="mdi-cube"
                                    title="BANCO SANGRE"
                                    formKey="banco"
                                    :form="form"
                                    :headers="recetaHeaders"
                                    :diagnosticos="meta.diagnosticos"
                                />
                            </v-col>
                            <v-col cols="12">
                                <RecetaGeneral
                                    icon="mdi-cube"
                                    title="OTROS PROCEDIMIENTOS"
                                    formKey="otrosCpt"
                                    :form="form"
                                    :headers="recetaHeadersOtros"
                                    :show-add-pack="false"
                                />
                            </v-col>
                        </v-row>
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
import RecetaGeneral from './_RecetaGeneral.vue'

export default {
    components: {
        RecetaGeneral,
    },

    data() {
        return {
            icon: 'mdi-file-document-outline',
            title: 'RECETA',
            loading: false,
            dialog: false,
            saving: false,
            action: null,

            form: new Form({
                IdCuenta: null,
                IdMedico: null,
                IdServicio: null,
                Servicio: null,
                Medico: null,
                Paciente: null,
                IdTipoFinanciamiento: null,

                Fecha: null,

                // header
                farmacia: this.getRecetaTemplate(5),
                rayos: this.getRecetaTemplate(21),
                ecografiaO: this.getRecetaTemplate(23),
                ecografiaG: this.getRecetaTemplate(20),
                tomografia: this.getRecetaTemplate(22),
                banco: this.getRecetaTemplate(11),
                patologia: this.getRecetaTemplate(2),
                anatomia: this.getRecetaTemplate(3),
                otrosCpt: this.getRecetaTemplate(0),
            }),

            recetas: [],

            meta: {
                diagnosticos: [],
                recetaDosis: [],
                recetaEstados: [],
                recetaVias: [],
                almacenes: [],
            },

            puntos: {
                farmacia:  5,
                rayos:  21,
                ecografiaO: 23,
                ecografiaG: 20,
                tomografia: 22,
                anatomia: 3,
                patologia: 2,
                banco: 11,
                rayos: 21,
                otrosCpt: 0,
            },

            recetaHeaders: [
                { value: 'NombreItem', text: ' NOMBRE' },
                { value: 'IdDiagnostico', text: 'DX', width: '60' },
                { value: 'Cantidad', text: 'CANT', width: '60' },
                { value: 'Hay', text: 'HAY', width: '30' }, //Hay Cpt
                { value: 'Observaciones', text: 'OBS', width: '200' },
                { value: 'actions', text: '', width: '50', align: 'center' },
            ],

            recetaHeadersOtros: [
                { value: 'NombreItem', text: ' NOMBRE' },
                { value: 'Cantidad', text: 'CANT', width: '100' },
                { value: 'Observaciones', text: 'OBS', width: '200' },
                { value: 'actions', text: '', width: '50', align: 'center'  },
            ],

            recetaHeadersFarmacia: [
                { value: 'NombreItem', text: ' NOMBRE' },
                { value: 'IdDiagnostico', text: 'DX', width: '60' },
                { value: 'Cantidad', text: 'CANT', width: '60' },
                { value: 'Hay', text: 'HAY', width: '30' }, //Hay haySaldo
                { value: 'IdDosis', text: 'DOSIS', width: '60' },
                { value: 'IdVia', text: 'VIA', width: '120' },
                { value: 'Observaciones', text: 'FRECUENCIA', width: '200' },
                { value: 'actions', text: '', width: '50', align: 'center'  },
            ],
        }
    },

    mounted() {
        // this.getMeta()
    },

    methods: {
        openForm({action='create', item, index}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index

            const IdCuenta = item.IdCuenta
            const IdMedico = item.IdMedico
            const IdServicio = item.IdServicio
            const Fecha = item.Fecha

            this.form.IdCuenta = IdCuenta
            this.form.IdServicio = IdServicio
            this.form.IdMedico = IdMedico
            this.form.Fecha = Fecha

            // console.log(this.form.data())

            this.getHeaderMeta()

            if(action!='create'){
                this.getRecetas()
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        getRecetaTemplate(IdPuntoCarga) {
            return {
                IdReceta: null,
                Estado: null,
                IdPuntoCarga: IdPuntoCarga,
                detalles: [],
            }
        },

        async getRecetas() {
            try {
                this.loading = true
                const params = {
                    IdCuenta: this.form.IdCuenta,
                    IdServicio: this.form.IdServicio,
                    IdMedico: this.form.IdMedico,
                    Fecha: this.form.Fecha,
                }
                const {data} = await this.form.get('/emergencia/recetas', {params})
                this.recetas = data.recetas

                this.form.farmacia = this.recetaPunto('farmacia', this.recetas)
                this.form.rayos = this.recetaPunto('rayos', this.recetas)
                this.form.ecografiaO = this.recetaPunto('ecografiaO', this.recetas)
                this.form.ecografiaG = this.recetaPunto('ecografiaG', this.recetas)
                this.form.tomografia = this.recetaPunto('tomografia', this.recetas)
                this.form.banco = this.recetaPunto('banco', this.recetas)
                this.form.patologia = this.recetaPunto('patologia', this.recetas)
                this.form.anatomia = this.recetaPunto('anatomia', this.recetas)
                this.form.otrosCpt = this.recetaOtros(data.otrosCpt)

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getHeaderMeta() {
            try {
                this.loading = true
                const params = {
                    IdCuenta: this.form.IdCuenta,
                    IdServicio: this.form.IdServicio,
                    IdMedico: this.form.IdMedico,
                    Fecha: this.form.Fecha,
                }
                const {data} = await this.form.get('/emergencia/recetas/header/meta', {params})

                const header = data.header
                this.form.Medico = header.Medico
                this.form.Servicio = header.Servicio
                this.form.Paciente = header.Paciente
                this.form.IdTipoFinanciamiento = header.IdTipoFinanciamiento

                Object.assign(this.meta, data.meta)

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        recetaOtros(otrosCpt){
            return {
                IdPuntoCarga: 0,
                IdCuentaAtencion: null,
                idMedicoReceta: null,
                detalles: otrosCpt,
            }
        },

        recetaPunto(key, recetas=[])
        {
            const punto = this.puntos[key]
            const receta = recetas.find(x => x.IdPuntoCarga == punto)
            return receta || this.getRecetaTemplate(punto)
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/recetas`: `/emergencia/recetas`
                const {data} = await this.form.submit(method, url)
                return

                if( this.action== 'create'){
                    this.$toast('success', 'Receta Registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Receta Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Receta Eliminada!')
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
