<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <BtnNew :byTypeReceta="byTypeReceta" :tiposReceta="_tiposReceta" :formMinimizado="formMinimizado"
                :readMode="readMode" :IdTipoRecetaAtencion="IdTipoRecetaAtencion" @click:crud="clickCrud($event)" />
            <!-- <v-spacer></v-spacer>
            <v-btn class="error" x-small @click="$refs.recetaHistory.open()" v-if="existeHistorial">
                <v-icon small left>mdi-timeline</v-icon>Historial
            </v-btn> -->
        </v-card-subtitle>
        <v-card-text class="px-0 py-0" v-if="items.length">
            <v-data-table dense :headers="headers" :items="itemsLocal" disable-sort disable-filtering disable-pagination
                hide-default-footer :loading="loading" show-expand item-key="IdReceta">
                <template v-slot:[`item.FechaRegistro`]="{ item }">
                    {{ item.FechaRegistro | moment('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.Estado`]="{ item }">
                    <v-chip x-small outlined :color="item.EstadoColor">{{ item.Estado }}</v-chip>
                </template>
                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud({ action: 'show', item, index })">
                                <v-icon small left>mdi-eye</v-icon>
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <!-- Solo se puede modificar si el estado esta en Registrado = 1 -->
                            <v-list-item @click="clickCrud({ action: 'edit', item, index })">
                                <v-icon class="success--text" small left>mdi-pencil</v-icon>
                                <v-list-item-title class="success--text">Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud({ action: 'delete', item, index })">
                                <v-icon class="error--text" small left>mdi-delete</v-icon>
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
        <!-- <RecetaHistory :IdEvolucion="IdEvolucion" :evoluciones="evoluciones" ref="recetaHistory"/> -->
    </v-card>
</template>
<script>
//import RecetaHistory from './RecetaHistory.vue'
import BtnNew from './BtnNew.vue';
export default {
    props: {
        readMode: { type: Boolean, default: false },
        atencion: { type: Object, default: () => { } },
        //   diagnosticos: { type: Array, default: () => [] },
        IdMedico: { type: Number },
        IdServicio: { type: Number },
        SecuenciaEstancia: { type: Number },
        IdEvolucion: { type: Number },
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        evoluciones: { type: Array, default: () => [] },
        tiposReceta: { type: Array, default: () => [] },
        byTypeReceta: { type: Boolean, default: false },
        title: { type: String, default: 'RECETAS - MEDICAMENTOS' },
        IdTipoRecetaAtencion: { type: Number },


    },
    components: {
        //   RecetaHistory,
        BtnNew,
    },
    data() {
        return {
            icon: 'mdi-pill',
            //title: 'RECETAS - MEDICAMENTOS',
            // loading: false,
            //  apiResource: '/common/receta-farms',
            apiResource: '/cqx/receta-quirurgico',
            itemsLocal: [],
            formMinimizado: false,
            form: new Form({
            }),
            headers: [
                { text: '', value: 'data-table-expand', align: 'center' },
                { text: 'Código', value: 'Receta', align: 'center' },
                { text: 'Atención', value: 'IdAtencion', align: 'center' },
                { text: 'Fecha Registro', value: 'FechaRegistro', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
            DISPOSITIVOSMEDICOS: 4,
            // items: [],
        }
    },
    mounted() {
        this.getData()

    },
    computed: {
        existeHistorial() {
            return this.evoluciones.some(item => item.RecetasFarm.length > 0);
        },
        _items() {
            if (this.IdTipoRecetaAtencion == this.DISPOSITIVOSMEDICOS)
                return this.items.filter(item => item.IdTipoRecetaAtencion == this.DISPOSITIVOSMEDICOS)
            else
                return this.items.filter(item => item.IdTipoRecetaAtencion != this.DISPOSITIVOSMEDICOS)
        },
        _tiposReceta() {
            return this.tiposReceta?.filter(item => item.value != this.DISPOSITIVOSMEDICOS)
        }
    },
    methods: {
        //         diagnostico(id) {
        //     return this.diagnosticos.find(x => x.IdDiagnostico == id) || {};
        // },
        onMinimizado(event) {
            console.log("📌 ResourceList reaccionó al minimizar",event);
            this.formMinimizado = event
            // Aquí puedes hacer:
            // this.getData(); 
            // this.expandirSección(); 
            // o cualquier acción específica
        },
        clickCrud({ action = 'create', item = null, index = null, idTipoRecetaAtencion = null }) {
            if (action == 'create') {
                item = {
                    IdReceta: null,
                    Fecha: null,
                    IdPuntoCarga: 5,
                    PuntoCarga: 'Farmacia',
                    IdServicio: this.IdServicio,
                    IdMedico: this.IdMedico,
                    IdEstado: 1,
                    IdCuenta: this.atencion.IdCuenta,
                    IdAtencion: this.atencion.IdAtencion,
                    SecuenciaEstancia: this.SecuenciaEstancia,
                    IdEvolucion: this.IdEvolucion,
                    Detalles: [],
                    IdTipoRecetaAtencion: !this.byTypeReceta ? this.IdTipoRecetaAtencion : idTipoRecetaAtencion,
                }
            } else {
                item = JSON.parse(JSON.stringify(item))
            }
            this.$emit('click:crud', { action, item, index })
        },
        updateItem({ action, item, index }) {
            if (action == 'create') {
                this.items.unshift(item)
            } else if (action == 'delete') {
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1)
            } else if (action == 'edit') {
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1, item)
            }
        },
        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.atencion.IdAtencion,
                }
                const { data } = await this.form.get(`${this.apiResource}`, { params })

                console.log('Respuesta del backend:', data)
                this.itemsLocal = data.data
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
                console.error('Error en getData:', error)
            } finally {
                this.loading = false
            }
        }
    },

    watch: {
        isMinimizado(newVal) {
            console.log('form-minimizado (watch)', newVal);
            if (newVal) {
                // Aquí puedes hacer acciones cuando se minimiza
            }
        }
    }
}
</script>

<style></style>
