<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex align-center py-2">
            <div class="flex-grow-1 text-center font-weight-bold">
                {{ title }}
            </div>
            <BuscarBienInsumoQuiru ref="BuscarBienInsumoQuiru" @select="handleBuscarServicio"
                :close-after-select="false" v-if="!readonly" />
        </v-card-subtitle>
        
        <v-card-text class="pa-0">
      
  
            <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort disable-pagination
                hide-default-footer>
                <template v-slot:[`item.ObservacionesMedicamentos`]="{ item, index }">
                    <input v-model="item.ObservacionesMedicamentos" type="text" :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`${formKey}.${index}.ObservacionesMedicamentos`)
                    }" :readonly="readonly" />
                </template>
                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import BuscarBienInsumoQuiru from './BuscarBienInsumoQuiru.vue'

export default {
    components: {
        BuscarBienInsumoQuiru,
    },
    props: {
        title: {
            type: String,
            default: 'II. USO DE INSUMOS'
        },
        atencion: { type: Object, default: () => { } },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
        IdCuenta: {
            type: [String, Number],
            required: true,
        },

        form: {
            type: Object,
            required: true
        },

        formKey: {
            type: String,
            required: true
        },

        readonly: {
            type: Boolean,
            default: false
        },
    },

    data() {
        return {
            apiResource: '/cqx/reporte-cirujano',
            loading: false,
            

            headers: [
                { text: "ID RECETA", value: "IdReceta" },
                { text: "Descripción", value: "Contenido", width: 700 }, 
                { text: 'CANTIDAD USADA', value: 'CantidadUsada', width: 50 },
                { text: 'OBSERVACIONES', value: 'ObservacionesMedicamentos', width: 150 },
                { text: '', value: 'actions', width: 50 }
            ],
        }
    },

    computed: {
        ...mapState({
            //  atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
        }),
        items() {
            return this.form[this.formKey]
        },

    },

    methods: {
        handleBuscarServicio(data) {
            this.addItem(data)
        },


        addItem(item) {
            const foundItem = this.items.find(i => i.IdReceta === item.IdReceta);

            if (foundItem) {
                this.$toast('warning', `La cirugía ${item.Nombre} ya ha sido agregada`);
                return;
            }

            if (Array.isArray(item.Detalles)) {
                item.Detalles.forEach(detalle => {
                    this.items.push({
                        IdReceta: item.IdReceta,
                        Nombre: item.Nombre,
                        Contenido: detalle.Nombre,
                        CantidadUsada: detalle.Cantidad,
                        ObservacionesMedicamentos: '',
                    });
                });
            } else {
                console.error('Detalles no encontrados o mal formateados', item.detalles);
            }
        },


        removeItem(item) {
            const index = this.items.findIndex(x => x.IdReceta === item.IdReceta)
            this.items.splice(index, 1)
        },
    }
}
</script>

<style scoped>
.input-cell {
    width: 100% !important;
    outline: 0 !important;
    text-align-last: center !important;
    background-color: #D7D7D7 !important;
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
