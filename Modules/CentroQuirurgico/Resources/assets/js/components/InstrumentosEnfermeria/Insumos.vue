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

                <!-- <template v-slot:[`item.Cantidad`]="{ item, index }">
                    <input v-model="item.Cantidad" type="text" :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`${formKey}.${index}.Cantidad`)
                    }" :readonly="readonly" />
                </template> -->
                <template v-slot:[`item.Observaciones`]="{ item, index }">
                    <input v-model="item.Observaciones" type="text" :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`${formKey}.${index}.Observaciones`)
                    }" :readonly="readonly" />
                </template>
            
                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
                <!-- <template v-slot:[`item.Contenido`]="{ item }">
                    <div v-html="getContenidoWithLineBreaks(item)"></div>
                </template>
                <template v-slot:[`item.CantidadPiezas`]="{ item }">
                    <div v-html="getCantidadPiezasWithLineBreaks(item)"></div>
                </template> -->
                <template v-slot:[`item.Contenido`]="{ item }">
                    <div>
                        <div v-for="(line, index) in getContenidoWithLineBreaks(item)" :key="'contenido-' + index">
                            {{ line }}
                        </div>
                    </div>
                </template> 

                <template v-slot:[`item.CantidadUsada`]="{ item }">
                    <div>
                        <div v-for="(line, index) in getCantidadPiezasWithLineBreaks(item)" :key="'cantidad-' + index">
                            {{ line }}
                        </div>
                    </div>
                </template> 
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import BuscarBienInsumoQuiru from  './BuscarBienInsumoQuiru.vue'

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
                { text: "Descripción", value: "Contenido" }, // Usa el mismo nombre del slot
                { text: 'CANTIDAD USADA', value: 'CantidadUsada', width: 150 },
                { text: 'OBSERVACIONES', value: 'Observaciones', width: 150 },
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

        // diagnosticos() {
        //     return this.form.Diagnosticos
        // },
        getContenidoWithLineBreaks() {
            return function (item) {
                return Array.isArray(item.Contenido) ? item.Contenido : item.Contenido.split('\n');
            };
        },
        getCantidadPiezasWithLineBreaks() {
            return function (item) {
                // Verificar si item.CantidadPiezas es una cadena
                if (typeof item.CantidadUsada === 'string') {
                    // Si es una cadena, la dividimos por saltos de línea
                    return item.CantidadUsada.split('\n');
                }
                // Si no es una cadena, devolvemos el valor tal cual (si es un arreglo, será iterado directamente)
                return item.CantidadUsada || [];
            };
        }
    },

    methods: {
        handleBuscarServicio(data) {
            this.addItem(data)
        },

        // addItem(item) {
        //     const foundItem = this.items.find(i => i.IdReceta === item.IdReceta)

        //     if (foundItem) {
        //         this.$toast('warning', `La cirugía ${item.Nombre} ya ha sido agregada`)
        //         return
        //     }

        //     this.items.push({
        //         IdReceta: item.IdReceta,
        //         Nombre: item.Nombre,
        //     })
        // },
        addItem(item) {
            const foundItem = this.items.find(i => i.IdReceta === item.IdReceta);

            if (foundItem) {
                this.$toast('warning', `La cirugía ${item.Nombre} ya ha sido agregada`);
                return;
            }

            if (Array.isArray(item.Detalles)) {
                // Creamos el contenido como un arreglo de nombres
                const contenido = item.Detalles
                    .map(detalle => detalle.Nombre);

                // Creamos la cantidad de piezas como un arreglo de cantidades
                const cantidadusada = item.Detalles
                    .map(detalle => detalle.Cantidad);
                     // Obtenemos los IdInstrumento correspondientes a los nombres
                // const instrumento = item.detalles
                //     .map(detalle => detalle.IdProcedencia);

                // console.log(contenido);
                // console.log(cantidadusada);

                // Añadimos el item al arreglo de items
                this.items.push({
                    IdReceta: item.IdReceta,
                    Nombre: item.Nombre,
                    Contenido: contenido,
                    CantidadUsada: cantidadusada,
                 //   IdProcedencia: instrumento  // Aquí estamos agregando los IdInstrumentos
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
