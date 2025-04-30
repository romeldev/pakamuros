<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex align-center py-2">
            <div class="flex-grow-1 text-center font-weight-bold">
                {{ title }}
            </div>
             <BuscarEquipoquirurgicoDialog ref="BuscarEquipoquirurgicoDialog" @select="handleBuscarServicio"
                :close-after-select="false" v-if="!readonly" /> 
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="items" @click:row="handleRowClick" disable-filtering
                disable-sort disable-pagination hide-default-footer>
                <template v-slot:[`item.Observaciones`]="{ item, index }">
                    <input v-model="item.Observaciones" type="text" :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`${formKey}.${index}.Observaciones`)
                    }" :readonly="readonly" />
                </template>
                <!-- <template v-slot:[`item.CantidadPiezas`]="{ item }" >
                    <div v-html="getCantidadPiezasWithLineBreaks(item)"></div>
                </template>

                <template v-slot:[`item.Contenido`]="{ item }" >
                    <div v-html="getContenidoWithLineBreaks(item)"></div>
                </template> -->
                <template v-slot:[`item.Contenido`]="{ item }">
                    <div>
                        <div v-for="(line, index) in getContenidoWithLineBreaks(item)" :key="'contenido-' + index">
                            {{ line }}
                        </div>
                    </div>
                </template>

                <template v-slot:[`item.CantidadPiezas`]="{ item }">
                    <div>
                        <!-- Iterar sobre las líneas de cantidad de piezas, si existe el salto de línea -->
                        <div v-for="(line, index) in getCantidadPiezasWithLineBreaks(item)" :key="'cantidad-' + index">
                            {{ line }}
                        </div>
                    </div>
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
import BuscarEquipoquirurgicoDialog from  './BuscarEquipoquirurgicoDialog.vue'

export default {
    components: {
        BuscarEquipoquirurgicoDialog,
    },
    props: {
        title: {
            type: String,
            default: 'III. EQUIPO ROPA'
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
            action: 'create',
            headers: [
                { text: 'NOMBRE DEL PAQUETE', value: 'Nombre', width: 200 },
                { text: 'PROCEDENCIA', value: 'Descripcion', width: 200 },
                { text: 'CONTENIDO', value: 'Contenido', width: 300 },
                { text: 'CANTIDAD', value: 'CantidadPiezas', width: 100 },
                { text: 'TOTAL DE PIEZAS ', value: 'TotalPiezas', width: 100 },
                { text: 'OBSERVACIONES', value: 'Observaciones', width: 150 },
             //   { text: 'ID', value: 'IdInstrumento', width: 150 },
                { text: '', value: 'actions', width: 50 }
            ],
        }
    },

    computed: {
        items() {
         //   console.log('Datos recibidos para renderizar:', this.form[this.formKey]); // Verificar datos recibidos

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
                if (typeof item.CantidadPiezas === 'string') {
                    // Si es una cadena, la dividimos por saltos de línea
                    return item.CantidadPiezas.split('\n');
                }
                // Si no es una cadena, devolvemos el valor tal cual (si es un arreglo, será iterado directamente)
                return item.CantidadPiezas || [];
            };
        }
    },

    methods: {
        handleBuscarServicio(data) {
            this.addItem(data)
        },

        handleRowClick(item) {
            this.fetchSetMaterialDetails(item.IdSetMateriales); 
        },

        async fetchSetMaterialDetails(IdSetMateriales) {
            try {
                this.loading = true;
                const response = await this.$axios.get(`/api/setMateriales/${IdSetMateriales}`); 
                const setMaterial = response.data;
                this.addItem(setMaterial);
            } catch (error) {
              //  console.error('Error al obtener los detalles del set de materiales', error);
             //   this.$toast('error', 'Error al obtener los detalles del set de materiales');
            } finally {
                this.loading = false;
            }
        },


 
        addItem(item) {
            const foundItem = this.items.find(i => i.IdSetEquipoRopa === item.IdSetEquipoRopa);

            if (foundItem) {
                this.$toast('warning', `La cirugía ${item.Nombre} ya ha sido agregada`);
                return;
            }

            if (Array.isArray(item.detalles)) {
                // Creamos el contenido como un arreglo de nombres
                const contenido = item.detalles
                    .map(detalle => detalle.Nombre);

                // Creamos la cantidad de piezas como un arreglo de cantidades
                const cantidadpieszas = item.detalles
                    .map(detalle => detalle.Cantidad);
                     // Obtenemos los IdInstrumento correspondientes a los nombres
                // const instrumento = item.detalles
                //     .map(detalle => detalle.IdProcedencia);

                // console.log(contenido);
                // console.log(cantidadpieszas);

                // Añadimos el item al arreglo de items
                this.items.push({
                    IdSetEquipoRopa: item.IdSetEquipoRopa,
                    Nombre: item.Nombre,
                    TotalPiezas: item.TotalPiezas,
                
                    Contenido: contenido,
                    CantidadPiezas: cantidadpieszas,
                    Descripcion:  item.Descripcion,
                 //   IdProcedencia: instrumento  // Aquí estamos agregando los IdInstrumentos
                });
            } else {
                console.error('Detalles no encontrados o mal formateados', item.detalles);
            }
        },



        removeItem(item) {
            const index = this.items.findIndex(x => x.IdSetEquipoRopa === item.IdSetEquipoRopa);
            this.items.splice(index, 1);
        },
    }
}
</script>
<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        text-align-last:center !important;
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
