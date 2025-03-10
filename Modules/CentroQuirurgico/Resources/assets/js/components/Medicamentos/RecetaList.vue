<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary" @click="clickCrud('create')">
                <v-icon small left>mdi-plus</v-icon> Nuevo
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table 
                dense 
                :headers="headers" 
                :items="items" 
                disable-sort 
                disable-filtering 
                :loading="loading" 
                show-expand 
                item-key="IdReceta" 
                class="custom-table">
 
                <template v-slot:[`item.Fecha`]="{ item }">
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                </template>
                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-menu offset-y tabindex="-1">
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on" tabindex="-1">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list>
                            <v-list-item @click="clickCrud('show', item, index)">
                                <v-list-item-title>
                                    <v-icon left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index)" >
                                <v-list-item-title>
                                    <v-icon left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index)" >
                                <v-list-item-title class="error--text">
                                    <v-icon left color="error">mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>

                        </v-list>
                    </v-menu>
                </template>
                

            </v-data-table>
        </v-card-text>

    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean, default: false },

        atencion: { type: Object, default: () => { } },
        diagnosticos: { type: Array, default: () => [] },
        IdMedico: { type: Number },
        IdServicio: { type: Number },

        SecuenciaEstancia: { type: Number },
        IdEvolucion: { type: Number },

       // items: { type: Array, default: () => [] },
        //loading: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'MEDICAMENTOS/INTRA SOP',
            loading: false,
            apiResource: '/common/receta-quirurgico',
            item: null,
            loading: false,
            items: [],

            form: new Form({
                IdRecetaGeneral: null,
                IdAtencion: null,
                IdReceta: null,
                FechaRegistro: null,
                Detalles: [] // La tabla necesita este campo para mostrar los datos
            }),
            headers: [
                { text: 'IdRecetaGeneral', value: 'IdRecetaGeneral' },
                { text: 'Atencion', value: 'IdAtencion' },
             //   { text: 'IdReceta', value: 'IdReceta' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            itemsLoaded: false,
            items: [],

            // items: [],
        }
    },

    mounted() {
        this.getData()
    },

    methods: {

        // diagnostico(id) {
        //     return this.diagnosticos.find(x => x.IdDiagnostico == id) || {}
        // },


        // async clickCrud(action = 'create', item = null, index = null) {
        //     if (action === 'create') {
        //         try {
        //             // Asegúrate de que this.atencion.IdAtencion tenga un valor válido
        //             if (!this.atencion || !this.atencion.IdAtencion) {
        //                 console.error("Error: IdAtencion no está definido.");
        //                 return;
        //             }

        //             // Obtener todas las recetas de la API enviando IdAtencion como parámetro
        //             const response = await axios.get('/common/receta-farms', {
        //                 params: { IdAtencion: this.atencion.IdAtencion }
        //             });

        //             item = {
        //                 ...response.data, // Mantiene los datos de la API
        //                 IdReceta: null,
        //                 Fecha: null,
        //                 IdPuntoCarga: 5,
        //                 PuntoCarga: 'Farmacia',
        //                 IdServicio: this.IdServicio,
        //                 IdMedico: this.IdMedico,
        //                 IdEstado: 1,
        //                 IdCuenta: this.atencion.IdCuenta,
        //                 IdAtencion: this.atencion.IdAtencion,
        //                 SecuenciaEstancia: this.SecuenciaEstancia,
        //                 IdEvolucion: this.IdEvolucion,
        //                 Detalles: [],
        //             };

        //         } catch (error) {
        //             console.error("Error obteniendo las recetas:", error.response?.data || error);
        //             return; // Detener la ejecución si hay error
        //         }
        //     } else {
        //         item = JSON.parse(JSON.stringify(item));
        //     }

        //     this.$emit('click:crud', { action, item, index });
        // },
        async clickCrud(action = 'create', item = null, index = null) {
            if (action === 'create') {
                try {

                    const response = await axios.get('/common/receta-farms', {
                        params: {
                            IdAtencion: this.atencion.IdAtencion
                        }
                    });

                    item = {
                        ...response.data,
                        //   IdReceta: null,
                        Fecha: null,
                        IdCuenta: this.atencion.IdCuenta,
                        IdAtencion: this.atencion.IdAtencion,
                        IdReceta: this.IdReceta,
                        Detalles: [],
                    };
                   
                } catch (error) {
                    console.error("Error obteniendo las recetas:", error.response?.data || error);
                    return;
                }
            }
            else if (action === 'show') {
                try {
                    if (!item || !item.IdRecetaGeneral) {
                        console.error("Error: No se ha proporcionado una receta válida.");
                        return;
                    }

                    const response = await axios.get(`/common/receta-quirurgico/${item.IdRecetaGeneral}`);
                    console.log("Respuesta completa de la API:", response);
                    console.log("response.data.data:", response.data.data);

                    if (!response.data || !response.data.data) {
                        console.error("Error: La API no devolvió datos válidos.");
                        return;
                    }

                    const recetaData = response.data.data;
                    console.log("Datos a asignar:", recetaData);

                    // Asignar correctamente los datos a `this.form`
                    this.form = recetaData;

                    console.log("Form después de la asignación:", this.form);
                } catch (error) {
                    console.error("Error obteniendo la receta:", error.response?.data || error);
                    return; // Detener la ejecución si hay error
                }
            } else {
                item = JSON.parse(JSON.stringify(item));
            }

            this.$emit('click:crud', { action, item, index });
            // else if (action === 'show') {
            //     try {
            //         if (!item || !item.IdRecetaGeneral) {
            //             console.error(" Error: No se ha proporcionado una receta válida.");
            //             return;
            //         }
            //         const response = await axios.get(`/common/receta-quirurgico/${item.IdRecetaGeneral}`);
            //         console.log(" Respuesta completa de la API:", response);
            //         console.log(" response.data.data:", response.data.data);

            //         if (!response.data || !response.data.data) {
            //             console.error(" Error: La API no devolvió datos válidos.");
            //             return;
            //         }

            //         const recetaData = response.data.data;

            //         console.log(" Datos a asignar:", recetaData);

            //         //  Asignar correctamente los datos a `this.form`
            //         item = recetaData
            //         console.log(" Form después de la asignación:", this.form);
            //     } catch (error) {
            //         console.error("Error obteniendo la receta:", error.response?.data || error);
            //         return; // Detener la ejecución si hay error
            //     }
            // } else {
            //     item = JSON.parse(JSON.stringify(item));
            // }

            // this.$emit('click:crud', { action, item, index });
        },

        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            this.$emit('click:crud',{action, item, index})
        },

        updateItem({ action, item, index }) {
            if (action == 'create') {
                this.items.unshift(item)
                this.$emit('submited', { item: item, action : action })
                this.getData()
            } else if (action == 'delete') {
                const foundIndex = this.items.findIndex(x => x.IdGeneralAtencion == item.IdGeneralAtencion)
                this.items.splice(foundIndex, 1)
                this.$emit('submited', { item: item, action : action })
            } else if (action == 'edit') {
                const foundIndex = this.items.findIndex(x => x.IdGeneralAtencion == item.IdGeneralAtencion)
                this.items.splice(foundIndex, 1, item)
            }
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.atencion.IdAtencion,
                    IdReceta: this.atencion.IdReceta,
                }
                const { data } = await this.form.get(`${this.apiResource}`, { params })
                this.items = data.data
               this.itemsLoaded = true     
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },


    }
}
</script>

<style scoped>
.custom-table>>>.v-data-table__expanded__content {
    box-shadow: none !important;
}
</style>
