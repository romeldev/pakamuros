<template>


    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <template v-if="controlestadoabierto === 0">
                <v-btn rounded class="ml-3" x-small color="primary" @click="clickCrud('create')" v-if="!readMode"
                    :disabled="!itemsLoaded">
                    <v-icon small left>mdi-plus</v-icon> Nuevo
                </v-btn>
            </template>
        </v-card-subtitle>

        <v-card-text class="pa-0">
            <v-data-table :headers="headers" dense :items="items" :items-per-page="5" density="compact" item-key="name"
                class="elevation-1">
                <template v-slot:[`item.FechaApertura`]="{ item }">

                    {{ formatFecha(item.FechaApertura) }}
                </template>
                <template v-slot:[`item.FechaCierre`]="{ item }">

                    {{ formatFecha(item.FechaCierre) }}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <template v-if="item.Estado === 'Abierto'">
                                <v-list-item @click="generaVistaPrevia(item)">
                                    <v-list-item-title>
                                        <v-icon left color="success">mdi-eye theme--light</v-icon>
                                        Vista Previa
                                    </v-list-item-title>
                                </v-list-item>

                                <v-list-item  @click="clickCrud('edit', item, index)" v-if="!readMode" :disabled="String(item.IdResponsable) !== String($user().IdEmpleado)" >
                                    <v-list-item-icon>
                                        <v-icon>mdi-pencil</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Editar</v-list-item-title>
                                </v-list-item>


                                <v-list-item  @click="clickCrud('delete', item, index)" v-if="!readMode" :disabled="String(item.IdResponsable) !== String($user().IdEmpleado)">
                                    <v-list-item-icon>
                                        <v-icon color="error">mdi-delete</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Eliminar</v-list-item-title>
                                </v-list-item>

                            </template>
                            <template v-else>
                                <v-list-item @click="clickCrud('show', item, index)">
                                    <v-list-item-icon>
                                        <v-icon>mdi-eye</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Ver</v-list-item-title>
                                </v-list-item>
                                <v-list-item @click="generaReporte(item)">
                                    <v-list-item-title>
                                        <v-icon left color="blue">mdi mdi-printer theme--light</v-icon>
                                        Imprimir
                                    </v-list-item-title>
                                </v-list-item>

                                <v-list-item 
                                v-if="controlestadoabierto === 0 && !readMode" 
                                @click="reabrirItem(item)" 
                                :disabled="String(item.IdResponsable) !== String($user().IdEmpleado)"
                              >
                                <v-list-item-icon>
                                  <v-icon color="primary">mdi-reload</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Reabrir</v-list-item-title>
                              </v-list-item>
                         

                            </template>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>
<script>
import moment from "moment";

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
    },

    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            title: 'NOTAS DE ENFERMERIA',
            loading: false,
            apiResource: `/enfermeria/notas-enfermeria`,
            controlestadoabierto: null,
            controlestadocerrado: null,
            headers: [
                { text: 'ID', value: 'IdNota' },
                { text: 'Fecha Apertura', value: 'FechaApertura' },
                { text: 'Responsable', value: 'IdResponsablee' },
                { text: 'Estado', value: 'Estado' },
                { text: 'Fecha Cierre', value: 'FechaCierre' },
                { text: 'Servicio', value: 'NombreServicio' },
                { text: 'Acciones', value: 'actions' },
                
            ],
            items: [],
            itemsLoaded: false,
            form: new Form({
            })
        }
    },

    mounted() {
        this.getData()
        console.log('66666--->')
    },
    methods: {
        // formatFecha(fecha) {
        //     console.log("hola fecha");
        //     return moment(fecha).format('DD/MM/YYYY HH:mm');
        // },
        clickCrud(action='create', item=null, index=null){
            if(action=='create') {
                console.log('aaa',item)
                item = [...this.items].filter(ne => ne.IdAtencion == this.IdAtencion).sort( (a, b) => b.IdNota - a.IdNota)[0] || { IdAtencion: this.IdAtencion , 
                    IdServicio: this.ServicioIngreso
                }
                // item = {
                //     IdAtencion: this.IdAtencion,
                //     Sato2: this.IdAtencion,
                //     Talla: this.IdAtencion,
                // }
            }

            const ingreso = {
                IdTipoEdad: this.Atencion.IdTipoEdad,
                Edad: this.Atencion.Edad,
                IdTipoSexo: this.Atencion.Paciente.IdTipoSexo
            }

            this.$emit('click:crud', {action, item, index, ingreso})
        },
        async reabrirItem(item) {


            //  traer por consulta si existe algun estado abierto
            //si es si
   
            const response = await axios.post('/enfermeria/actualizar_notasdatossubjetivos_null/'+item.IdNota, {
                            campo: 'Estado', 
                            DatosObjetivos: '0',
                        });

            console.log('Respuesta del servidor:', response);

           // Llamar a this.getData() después de recibir una respuesta exitosa
            await this.getData();
         
            // Actualizar el contador de estados
            this.controlestadoabierto++;
            this.controlestadocerrado--;

            // Si no hay items en estado "Cerrado", ocultar el botón "Crear"
            if (this.controlestadocerrado === 0) {
                this.mostrarBotonCrear = false;
            }
            // Emitir un evento con el item actualizado
            this.$emit('itemReabierto', item);
            console.log('Evento recibido:', item);
        },
     
        formatFecha(fecha) {
            if (!fecha) {
                return ''; // Retorna una cadena vacía si la fecha es null o undefined
            }

            console.log("hola fecha");
            return moment(fecha).format('DD/MM/YYYY HH:mm');
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                    IdEmerHosp: this.Atencion.EmerHosp?.Atencion.IdAtencion
                  
                }
                const { data } = await this.form.get(this.apiResource, { params })
                this.items = data.data
                this.itemsLoaded = true
                let countAbierto = 0;
                let countCerrado = 0;
                this.items.forEach(item => {
                    if (item.Estado.toLowerCase() === "abierto") {
                        countAbierto++;
                    } else if (item.Estado.toLowerCase() === "cerrado") {
                        countCerrado++;
                    }
                    
                });
                this.controlestadoabierto = countAbierto
                this.controlestadocerrado = countCerrado
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        openForm(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            this.$emit('click:crud', { action, item, index })
        },
        generaReporte(item) {
            console.log('pdf-->', item)
            window.open(`/enfermeria/nota/pdf/${item.IdNota}`);
        },
        generaVistaPrevia(item) {
            console.log('pdf-->', item)
            window.open(`/enfermeria/notaVista/pdfVistaPrevia/${item.IdNota}`);
        },
        updateItem({ action, item, index }) {
            if (action == 'create') {
                //this.items.unshift(item)
                this.getData()
              
            } else if (action == 'delete') {
                // const foundIndex = this.items.findIndex(x => x.IdNota == item.IdNota)
                // this.items.splice(foundIndex, 1)
                this.getData()

            }else if (action == 'cerrarnota'){
                this.getData()
            } else if (action == 'edit') {
                // const foundIndex = this.items.findIndex(x => x.IdNota == item.IdNota)
                // this.items.splice(foundIndex, 1, item)
                this.getData()

            }
        },

    }
}
</script>
<style>

</style>
