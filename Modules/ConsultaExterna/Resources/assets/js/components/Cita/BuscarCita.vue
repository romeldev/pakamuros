<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-row>
                    <v-col cols="12" class="d-flex">
                        <v-icon left>{{icon}}</v-icon>
                        <span class="mt-1">{{ title }}</span>


                        <div style="width: 330px;">
                            <v-text-field dense outlined rounded
                                class="ml-5"
                                placeholder="Buscar por cuenta | Historia Clínica "
                                v-model="form.BuscarTexto"
                                hide-details="auto"
                                autofocus
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </div>

                        <v-spacer></v-spacer>

                        <!--v-chip small
                            class="primary mt-2 mr-3"
                            @click="onNew()"
                        >
                            Nuevo
                        </v-chip-->

                        <v-btn icon @click="close()" tabindex="-1">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
                
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" class="d-flex align-center justify-center">
                        <div class="px-2" style="background-color: #f9efe1;">
                            <span class="mt-2 pr-2"><strong>Fecha:</strong> {{ $moment(this.item?.Fecha).format('DD/MM/YYYY') }}</span>
                            <span class="mt-2 pr-2"><strong>Hora Inicio:</strong>  {{this.item?.HoraInicio}}</span>
                            <span class="mt-2"><strong>Hora Fin:</strong>  {{this.item?.HoraFin}}</span>
                        </div>
                        
                    </v-col>
                </v-row>
                <v-data-table
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    disable-sort
                    disable-filtering
                    disable-pagination
                    hide-default-footer
                    mobile-breakpoint="0"
                >
                    <template v-slot:[`item.actions`]="{ item }" >
                        <v-btn @click="onSelect(item)" icon small title="Transferir Cita">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>
                    <template v-slot:[`item.FechaNacimiento`]="{ item }" >
                        {{  item.FechaNacimiento? $moment(item.FechaNacimiento).format('DD/MM/YYYY'): null }}
                    </template>
                </v-data-table>

            </v-card-text>
            <v-card-actions>
                <div style="width: 120px;">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Item por pagina"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </div>
                <v-pagination class="mx-auto"
                    v-model="page"
                    :length="pageCount"
                    total-visible="7"
                    @input="getData(false)"
                ></v-pagination>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    /*props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
    },*/

    /*props: {
        programacion: { type: Object, default: () => null }
    },*/

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'BUSCAR - CITA',
            apiResource: '/externa/citas-periodo-servicio',
            dialog: false,

            form: new Form({
                BuscarTexto: null,
            }),

            loading: false,
            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            headers: [
                { text: '', value: 'actions', width: '50px', align: 'center' },
                { text: 'N° Historia', value: 'NroHistoria' },
                { text: 'N° Cuenta', value: 'IdCuenta' },
                //{ text: 'Especialidad', value: 'Especialidad' },
                { text: 'Servicio', value: 'ServicioNombre' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Hora Inicio', value: 'HoraInicio' },
                { text: 'Hora Fin', value: 'HoraFin' },
            ],

            programacion: null,
            item: null,
            estadoModal: false

        }
    },

    mounted(){
        //console.log('programacion::'+this.programacion);
    },

    methods: {
        onNew() {
            this.$emit('click:new')
            this.close()
        },

        async onSelect(data) {
            //console.log('data transferir::'+JSON.stringify(data));
            await this.transferirCita(data);
            //this.$emit('click:select', data)
            //if(this.closeAfterSelect) this.close()
        },

        async open(programacion, item) {
            this.programacion = programacion
            this.item = item
            this.estadoModal = false
            this.form.clear()
            this.form.reset()
            this.dialog = true
            //console.log('programacion:::'+JSON.stringify(programacion));
            //console.log('item:::'+JSON.stringify(item));
        },

        async close() {
            //console.log('estado modal::'+this.estadoModal);
            //elimino el cupo creado y lanzo websocket
            //if (this.action == 'create' && !this.itemAux.EsCitaAdicional) {    
              if(!this.estadoModal)  await this.lanzarEvento(this.item,'cerrar')
            //}
            //if ((this.action == 'create' || this) && !this.itemAux.EsCitaAdicional) {    
            //await this.lanzarEvento(this.item,'cerrar')
            //}
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.items = []
            this.page = 1
            this.pageCount = 0
        },
        async lanzarEvento(item,action){
            try {
                await axios.post(`/externa/admisiones/evento/message`,{
                    formData: { ...item, 'action':action }
                })
                this.estadoModal = true
                //return true
            } catch (error) {
                console.error(error)
                this.$toast('info', 'Cupo Ocupado!!')
                //return false
            }
        },

        async transferirCita(cita){
            try {
                const {data} = await axios.post(`/externa/transferir-cita`, {
                    cita: cita,
                    cupo: this.item
                })
                this.estadoModal = true
                this.close()
                //console.log('respuesta::'+JSON.stringify(data));
            } catch (error) {
                console.log(error);
            }
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1

            try {
                this.loading = true
                const params = {
                    buscarTexto: this.form.BuscarTexto,
                    servicioOrigen: this.item.IdServicio,
                    especialidadId: this.programacion.IdEspecialidad,
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                //console.log('citasss:::'+JSON.stringify(data));
                this.items = data.data

                this.pageCount = data.data.length==0? 0: data.meta.last_page
                /*if (this.items.length == 1) {
                    this.onSelect(this.items[0])
                }*/
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener los datos')
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style scoped>
.input-prepend >>> .v-input__prepend-outer {
    margin-top: 0px !important;
}
</style>
