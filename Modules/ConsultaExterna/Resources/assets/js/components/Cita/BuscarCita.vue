<template>
    <v-dialog
        v-model="dialog"
        scrollable width="950"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card>
            <v-card-title>
                        <v-icon left>{{icon}}</v-icon>
                        <span>{{ title }}</span>


                        <div style="width: 250px;">
                            <v-text-field dense outlined rounded
                                class="ml-3"
                                label="N° Cuenta | Historia Clínica"
                                v-model="form.BuscarTexto"
                                hide-details="auto" maxlength="8"
                                append-icon="mdi-magnify"
                                @keyup.enter="getData()"
                                @click:append="getData()"
                            ></v-text-field>
                        </div>

                        <v-spacer></v-spacer>
                        <v-btn dark fab x-small color="error" @click="close()" tabindex="-1">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" class="d-flex align-center justify-center">
                        <v-alert dense text type="warning" class="mb-0">
                            <span><strong>Fecha:</strong> {{ $moment(this.item?.Fecha).format('DD/MM/YYYY') }}</span>
                            <span><strong>Hora Inicio:</strong>  {{this.item?.HoraInicio}}</span>
                            <span><strong>Hora Fin:</strong>  {{this.item?.HoraFin}}</span>
                        </v-alert>
                        
                    </v-col>
                    <v-col cols="12" sm="12" md="12" class="mb-2">
                        <v-data-table
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            disable-sort
                            disable-filtering
                            disable-pagination
                            hide-default-footer
                            class="elevation-2 rounded"
                        >
                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn v-if="mostrarMensaje(item) == ''" :loading="saveLoading" @click="onSelect(item)" icon small title="Reprogramar Cita">
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                                <v-tooltip v-if="mostrarMensaje(item) != '' " top >
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon small v-bind="attrs" v-on="on">
                                            <v-icon color="warning">mdi-alert </v-icon>
                                            </v-btn>
                                        </template>
                                        <span>{{mostrarMensaje(item)}}</span>
                                </v-tooltip>
                            </template>
                            <template v-slot:[`item.FechaNacimiento`]="{ item }" >
                                {{  item.FechaNacimiento? $moment(item.FechaNacimiento).format('DD/MM/YYYY'): null }}
                            </template>
                        </v-data-table>
                    </v-col>
                    <v-col cols="12" sm="2" md="2">
                            <v-select dense outlined
                                v-model="itemsPerPage"
                                :items="[10, 25, 50, 100]"
                                label="Ítems por página"
                                hide-details="auto"
                                @change="getData()"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="10" md="10">
                            <v-pagination
                                v-model="page"
                                :length="pageCount"
                                total-visible="5"
                                @input="getData(false)"
                            ></v-pagination>
                        </v-col>
                </v-row>

            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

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
            saveLoading: false,
            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            message: null,

            headers: [
                { text: '', value: 'actions', width: '50px', align: 'center' },
                { text: 'N° Historia', value: 'NroHistoria', align: 'center' },
                { text: 'N° Cuenta', value: 'IdCuenta', align: 'center' },
                //{ text: 'Especialidad', value: 'Especialidad' },
                { text: 'Consultorio', value: 'ServicioNombre', align: 'center' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Fecha Cita', value: 'Fecha', align: 'center' },
                { text: 'Hora Inicio', value: 'HoraInicio', align: 'center' },
                { text: 'Hora Fin', value: 'HoraFin', align: 'center' },
            ],

            programacion: null,
            item: null,
            action: false, // si es falso no se llego a registrar la accion y libera el cupo | si es true se llego a realizar la accion y el cupo se libera desde el mismo registro

        }
    },

    created(){
        window.addEventListener('beforeunload', this.handleBeforeUnload);
    },

    methods: {

        async handleBeforeUnload(event) {
            
            if(!this.action && this.item) await this.ocuparLiberarCupo(this.item,'cerrar')
            Echo.leave("cita");
            Echo.leave("cupo");
        },
        
        mostrarMensaje(item){
            let mensaje = ''
            if(!item.EstadoFecha){
                mensaje += 'Cita con fecha pasada, '
            }
            if(!item.EstadoEspecialidad){
                mensaje += 'Especialidades diferentes, '
            }
            if(!item.EstadoCodigoServicioRenaes){
                mensaje += 'Servicios diferentes, '
            }
            if(!item.EstadoTiempoPromedioAtencion){
                mensaje += 'Tiempo de atención diferente, '
            }
            if(item.Triaje){
                mensaje += 'Ya pasó triaje, '
            }
            if(item.FechaEgreso){
                mensaje += 'Cita atendida'
            }
            
            return mensaje
        },

        async onSelect(data) {
            if (data.IdRecetaV) {
                this.$store.dispatch("SHOW_CONFIRM", {
                    title: "",
                    message: 'La Cita tiene una atención vinculada',
                    callback: () => {
                        this.transferirCita(data);
                    },
                });
            }else await this.transferirCita(data);
        },

        async open(programacion, item) {
            this.programacion = programacion
            this.item = item
            this.action = false
            this.form.clear()
            this.form.reset()
            this.dialog = true
        },

        async close() {
   
            if(!this.action)  await this.ocuparLiberarCupo(this.item,'cerrar')
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.items = []
            this.page = 1
            this.pageCount = 0
        },
        async ocuparLiberarCupo(item,action){
            try {
                await axios.post(`/externa/admisiones/evento/message`,{
                    ...item, 'action':action
                })
                this.action = true
            } catch (error) {
                console.error(error)
                this.$toast("error", error.message);
                if (error.response && error.response.status == 419) {
                    window.location.reload(true);
                }           
            }
        },

        async transferirCita(cita){
            try {
                this.saveLoading = true
                const {data} = await axios.post(`/externa/transferir-cita`, {
                    cita: cita,
                    cupo: this.item
                })
  
                this.action = true // para que al momento del close() no llame a await this.ocuparLiberarCupo(this.item,'cerrar')
                this.close()
                
            } catch (error) {
                if (error.response && error.response.status == 422) {
                    let errors = error.response.data.errors                 
                    this.$toast("info", errors.reprogramacion[0]);
                }else{
                    this.$toast("error", error.message);
                    console.log(error);
                }
            } finally{
                this.saveLoading = false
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
                this.items = data.data

                this.pageCount = data.data.length==0? 0: data.meta.last_page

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
