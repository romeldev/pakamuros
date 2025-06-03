<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <BuscadorRecetaFarm class="ml-3" @receta-seleccionada="handleBuscar" title="Recetas" />
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <table class="table table-bordered table-sm" style="margin-bottom: 0px;">
                    <thead style="background-color: #115884; color: white !important;">
                        <tr class="text-center">
                            <th>MEDICAMENTOS</th>
                            <th width="100">VÍA</th>
                            <th>DOSIS</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody style="background-color: #f3faff;">
                        <!-- <tr v-for="(item, index) in form.Detalles.filter(x => x.TipoProducto == 0)"
                            :key="`med-${index}`"> -->
                            <tr v-for="item in form.Detalles.filter(x => x.TipoProducto == 0)" :key="`med-${item.IdItem}`">

                            <!-- NOMBRE -->
                            <td>
                                {{ item.Nombre }}
                            </td>
                            <!-- VIA -->
                            <td>
                                <select v-model="item.IdVia" :class="{
                                    'input-cell': true,
                                    'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.IdVia`)
                                }" :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.IdVia`) || ''"
                                    :disabled="readonly">
                                    <option :value="null">Select</option>
                                    <option v-for="(x, key) in meta.vias" :key="key" :value="x.value" v-html="x.text">
                                    </option>
                                </select>
                            </td>
                            <!-- DOSIS UNITARIA -->
                            <td>
                                <input type="number" v-model="item.DosisUnitaria" :class="{
                                    'input-cell': true,
                                    'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.DosisUnitaria`)
                                }" :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.DosisUnitaria`) || ''"
                                    :disabled="readonly">
                            </td>
                            <!-- actions -->
                            <td class="text-center">
                                <v-btn @click="removeItem(item)" icon small tabindex="-1" :disabled="readonly">
                                    <v-icon color="error" small>mdi-delete</v-icon>
                                </v-btn>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <v-alert dense outlined type="error" class="m-0" v-if="this.form.errors.has('message')"
                    icon="mdi-alert">
                    {{ this.form.errors.get('message') }}
                </v-alert>
            </v-card-text>
            <v-card-actions class="d-flex">
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" :loading="saving" v-if="action == 'create'">Crear</v-btn>
                <v-btn color="success" @click="onSubmit()" :loading="saving" v-if="action == 'edit'">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" :loading="saving" v-if="action == 'delete'">Eliminar</v-btn>
            </v-card-actions>
        </v-card>

        <DialogSync ref="prompt" width="500">
            <template slot-scope="{ value }">
                <v-select color v-model="value.diagnostico"
                    :items="diagnosticos.map(x => ({ ...x, text: `${x.Codigo} - ${x.Diagnostico}`, value: x.IdDiagnostico }))"
                    label="Seleccione un diagnostico" return-object></v-select>
            </template>
        </DialogSync>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'
//import SelectorPaqueteFarmacia from '@moduleCommon/components/Common/SelectorPaqueteFarmacia.vue'
import BuscadorRecetaFarm from './BuscadorRecetaFarm.vue'


export default {
    components: {
        //SelectorPaqueteFarmacia
        BuscadorRecetaFarm
    },

    props: {
        atencion: { type: Object, default: () => { } },
        diagnosticos: { type: Array, default: () => [] },
        IdFarmacia: { type: Number },
        IdServicio: { type: Number },

        tiposReceta: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-pill',
            //title: 'RECETA - DETALLE',
           // apiResource: '/common/receta-farms',
            apiResource: '/cqx/receta-quirurgico',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdReceta: null,
                Fecha: null,
                IdPuntoCarga: null,
                IdServicio: null,
                IdMedico: null,
                IdEstado: 1,
                IdCuenta: null,
                IdAtencion: null,
                SecuenciaEstancia: null,
                IdEvolucion: null,
                PuntoCarga: null,
                Detalles: [],
                //RecetaInterna:false,
                IdTipoRecetaAtencion: null,
                IdUnidadMedidaDosis: null,
            }),

            index: null,
            action: null,

            headers: [
                { text: 'NOMBRE', value: 'Nombre', },
                { text: 'DX', value: 'IdDiagnostico', width: '100', align: 'center' },
                { text: 'HAY', value: 'Hay', width: '30', align: 'center' }, //Hay haySaldo
                { text: 'VIA', value: 'IdVia', width: '130', align: 'center' },
                // { value: 'IdDosis', text: 'DOSIS', width: '80', align: 'center'  },
                { text: 'DOSIS(U)', value: 'DosisUnitaria', width: '80', align: 'center' },
                { text: 'UM', value: 'UnidadMedida', width: '80', align: 'center' },
                { text: 'FRECUENCIA', value: 'IdFrecuencia', width: '200', align: 'center' },
                { text: 'CANT', value: 'Cantidad', width: '80', align: 'center' },
                { text: 'DURACION', value: 'DuracionTratamiento', width: '80', align: 'center' },
                { text: '', value: 'actions', width: '50', align: 'center' }
            ],

            meta: {
                vias: [],
                dosis: [],
                farmacias: [],
                frecuencias: [],
                unidadMedidas: [],
            },
            metaLoaded: false,

            DOSISUNITARIA: 1,
            ALTA: 2,
            RAPIDA: 3,
            SOLICITUDDISPOSITIVOS: 4,

        }
    },

    computed: {
        ...mapState({
            puntosOrdenesMedicas: (state) => state.repo.maestras.puntosOrdenesMedicas,
        }),

        _puntoCarga() {
            return this.puntosOrdenesMedicas.find(x => x.IdPuntoCarga == this.form.IdPuntoCarga) || {}
        },

        readonly() {
            return ['delete', 'show'].includes(this.action)
        },


        _itemsSinStock() {
            return this.form.Detalles.filter(x => !x.Hay)
        },

        title() {
            let tipo = this.tiposReceta?.find(item => item.value === this.form.IdTipoRecetaAtencion);
            return `RECETA ${tipo ? tipo.text.toUpperCase() : ''} - DETALLE `
        }
    },

    methods: {

        realIndex(IdItem) {
            return this.form.Detalles.findIndex(x => x.IdItem == IdItem)
        },
    
      
        handleBuscar(item) {
            console.log('🔍 Datos del item recibido:', item);
            console.log('📦 Estado actual de this.form:', this.form);
            console.log('📋 this.form.Detalles:', this.form.Detalles);
            let nuevaEntrada = {
                IdItem: item.IdItem,
                IdAtencion: item.idCuentaAtencion,
                IdReceta: item.idReceta,
                Nombre: item.Nombre,
                IdVia: item.IdVia || null,      // Se usa en el <select>
                Via: item.Via || '',            // Si lo necesitas mostrar
                DosisUnitaria: item.DosisUnitaria || 1, // Se usa en input
                Cantidad: 1,
                TipoProducto: 0                 // ¡Necesario para que se vea en la tabla!
            };

            this.form.Detalles.push(nuevaEntrada);
        },

        removeItem(item) {
            const index = this.form.Detalles.findIndex(x => x.IdItem == item.IdItem)
            this.form.Detalles.splice(index, 1)
        },

        openForm({ action, item, index }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index

            this.form.fill(item)

            if (!this.loadedMeta) {
                this.getMeta()
            }
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
            this.index = null
        },

        async onSubmit() {
            if (this.action == 'delete' && !confirm("¿Desea eliminar el registro?")) { return }
            try {
                this.saving = true
                this.form.clear()
                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdReceta}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Solicitud Registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Solicitud Actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Solicitud Eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFormRecetas',
                }
                const { data } = await this.form.get('/common', { params })
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style scoped>
.input-cell {
    width: 100% !important;
    outline: 0 !important;

    text-align-last: center !important;
}

.input-cell:focus {
    border: solid;
    border-width: 1px !important;
    border-color: #2B81D6 !important
}

.input-invalid {
    border: solid;
    border-width: 1px !important;
    border-color: red !important
}
</style>
