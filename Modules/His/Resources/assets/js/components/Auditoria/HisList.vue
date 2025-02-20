<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <!--v-btn small color="primary" rounded class="ml-3"
                @click="clickCrud()"
                v-if="$canItem('Fuas', 'Agregar')"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn-->
            <v-btn small color="primary" rounded class="ml-3"
                @click="$refs.ListarPeriodos.open()"
            >
                <v-icon left>mdi-calendar-blank-multiple</v-icon>
                Listar Periodos
            </v-btn>
            <v-btn small color="primary" rounded class="ml-3"
                @click="$refs.ConsultarPeriodo.open()"
            >
                <v-icon left>mdi-calendar-outline</v-icon>
                Consultar Periodo
            </v-btn>
            <v-btn small color="primary" rounded class="ml-3"
                @click="$refs.SeleccionarAtencion.open()"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>

        </v-card-title>
        <v-card-text class="px-0 py-0">
            <v-row class="px-3">
                <!-- Desde -->
                <v-col cols="12" sm="12" md="2">
                    <v-text-field dense outlined clearable
                        type="date"
                        label="Desde"
                        v-model="form.FechaInicio"
                        hide-details="auto"
                        :error="form.errors.has('FechaInicio')"
                        :error-messages="form.errors.get('FechaInicio')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- IdServicio -->
                <v-col cols="12" sm="12" md="2">
                    <v-text-field dense outlined clearable
                        type="date"
                        label="Hasta"
                        v-model="form.FechaFin"
                        hide-details="auto"
                        :error="form.errors.has('FechaFin')"
                        :error-messages="form.errors.get('FechaFin')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>

                <!-- Estado -->
                <v-col cols="12" sm="12" md="2">
                    <v-select dense outlined multiple
                        :items="meta.hisEstados"
                        label="Estado"
                        v-model="form.IdEstado"
                        hide-details="auto"
                        :error="form.errors.has('Estado')"
                        :error-messages="form.errors.get('Estado')"
                        @keyup.enter="getData()"
                    ></v-select>
                </v-col>

                <v-col cols="12" sm="12" md="5">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 200px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    placeholder="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="12" md="2" class="pt-0 mb-1">
                    <v-autocomplete dense outlined clearable
                        :items="meta.tiposServicio"
                        label="Tipo Servicio"
                        v-model="form.IdTipoServicio"
                        hide-details="auto"
                        :error="form.errors.has('ServicioId')"
                        :error-messages="form.errors.get('ServicioId')"
                        @change="changeTipoServicio()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="12" md="3" class="pt-0 mb-1">
                    <v-autocomplete dense outlined clearable
                        :items="_especialidades"
                        label="Especialidades"
                        v-model="form.IdEspecialidad"
                        hide-details="auto"
                        :error="form.errors.has('ServicioId')"
                        :error-messages="form.errors.get('ServicioId')"
                        @change="changeEspecialidades()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="12" md="3" class="pt-0 mb-1">
                    <v-autocomplete dense outlined clearable
                        :items="_servicios"
                        label="Consultorio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('ServicioId')"
                        :error-messages="form.errors.get('ServicioId')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>

                <v-col cols="12" sm="12" md="4" class="pt-0 mb-1">
                    <!--CBuscadorEmpleado @selected="selected" :label="'Digitador'" /-->
                    <CBuscadorMedico @selected="selected" />

                </v-col>

            </v-row>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.FechaIngreso`]="{ item }" >
                    {{ item.FechaIngreso | moment('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.FechaCrea`]="{ item }" >
                    {{ item.FechaCrea | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small dark
                        :color="item.Estado.Color"
                    >{{item.Estado.Descripcion}}</v-chip>

                    <v-btn icon small @click="$refs.ViewTrama.open(item.Id)" v-if="item.Estado.Id == '2'">
                        <span class="mdi mdi-code-json"></span>
                    </v-btn>
                    

                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <template>
                        <v-btn icon small @click="sendConfirm(item)" v-if="item.Estado.Id == '2'">
                            <v-icon>mdi-file-send</v-icon>
                        </v-btn>
                    </template>
                    <v-menu offset-y v-if="auditorConsultar || auditorModificar || auditorEliminar">
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                <v-icon>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense class="py-0">
                            
                            <v-list-item @click="clickCrud('show', item, index)" v-if="auditorConsultar">
                                <v-list-item-title>
                                    <v-icon left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickCrud('edit', item, index)" v-if="auditorModificar && !(item.Estado.Id == estadoEnviado || item.IdCitaMinsa)">
                                <v-list-item-title>
                                    <v-icon left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickCrud('delete', item, index)" v-if="auditorEliminar && !(item.Estado.Id == estadoEnviado || item.IdCitaMinsa)">
                                <v-list-item-title class="error--text">
                                    <v-icon left color="error">mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickCrud('delete-send', item, index)" v-if="auditorEliminar && item.Estado.Id == estadoEnviado && item.IdCitaMinsa">
                                <v-list-item-title class="error--text">
                                    <v-icon left color="error">mdi-folder-remove</v-icon>
                                    Eliminar Envío a HISMINSA
                                </v-list-item-title>
                            </v-list-item>

                            <!--v-list-item @click="clickCrud('update-send', item, index)" v-if="auditorEliminar && item.Estado.Id == estadoEnviado && item.IdCitaMinsa">
                                <v-list-item-title>
                                    <v-icon left>mdi mdi-folder-edit</v-icon>
                                    Modificar Envío a His
                                </v-list-item-title>
                            </v-list-item-->

                        </v-list>
                    </v-menu>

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

        <ListarPeriodosHis ref="ListarPeriodos" />
        <ConsultarPeriodoHis ref="ConsultarPeriodo" />
        <SeleccionarAtencion ref="SeleccionarAtencion" @selected="clickCrud('create', $event, null, meta )" />
        <ViewTrama ref="ViewTrama" />
        <v-overlay :value="isSending" relative>
            <div>
                <v-progress-circular indeterminate size="40" color="primary"></v-progress-circular>
                <p>Enviando trama...</p>
            </div>
        </v-overlay>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import ConsultarPeriodoHis from '../Common/ConsultarPeriodoHis.vue';
import ListarPeriodosHis from '../Common/ListarPeriodosHis.vue';
import SeleccionarAtencion from './SeleccionarAtencion.vue';
import ViewTrama from './ViewTrama.vue';

export default {
    components: {
        ListarPeriodosHis,
        ConsultarPeriodoHis,
        SeleccionarAtencion,
        ViewTrama
    },

    data() {
        return {
            icon: 'mdi-file-multiple-outline',
            title: 'REGISTROS HIS',
            loading: false,
            apiResource: '/his/atenciones-his',

            form: new Form({
                IdCuenta: null,
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
                FechaInicio: null,
                FechaFin: this.$moment().format('YYYY-MM-DD'),
                IdEstado: null,
                FormatoManual: 0,
                IdServicio: null,
                IdMedico: null,
                IdTipoServicio: null,
                IdEspecialidad: null,

            }),

            headers: [
                { text: 'ID', value: 'Id' },
                { text: 'Fecha Atención', value: 'FechaIngreso' },
                { text: 'Consultorio', value: 'Servicio' },
                { text: 'Asegurado', value: 'Paciente' },
                { text: 'F.Creación', value: 'FechaCrea' },
                //{ text: 'Digitador', value: 'UsuarioCrea' },
                { text: 'Atiende', value: 'Atiende' },
                { text: 'Cuenta', value: 'Cuenta' },
                { text: 'IdCita Minsa', value: 'IdCitaMinsa'},
                { text: 'Estado', value: 'Estado' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],
            estadoEnviado: 3,

            synchronizing: [],

            itemsPerPage: 25,
            pageCount: 0,
            page: 1,

            filtros: [
                { text: 'Cuenta', value: 'NroCuenta' },
                { text: 'Nro Historia', value: 'NroHistoria' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Cita Minsa', value: 'IdCitaMinsa' },
            ],

            loadingMeta: false,
            meta: {
                servicios: [],
                //tiposDocumento: [],
                //etnias: [],
                //condiciones: [],
                //tiposEdad: [],
                //financiadores: [],
                //tiposSexo: [],
                //paises: [],
                //condicionesEmpleado: [],
                //profesiones: [],
                hisEstados: [],
                tiposServicio: [],
                especialidades: [],
            },
            isSending: false,

        }
    },

    mounted() {
        this.getData()
        this.getMeta()
    },

    computed:{
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
            tiposServicio: state => state.repo.maestras.tiposServicios,
            especialidades: state => state.repo.maestras.especialidades,
        }),

        _especialidades(){
            return this.form.IdTipoServicio ? this.especialidades.filter(especialidad => especialidad.IdTipoServicio === this.form.IdTipoServicio) : this.especialidades
        },

        _servicios(){
            return this.servicios.filter(servicio => {
                return (
                    (!this.form.IdTipoServicio || servicio.IdTipoServicio == this.form.IdTipoServicio) &&
                    (!this.form.IdEspecialidad || servicio.IdEspecialidad == this.form.IdEspecialidad)
                );
            })
        },

        auditorConsultar(){
            return this.$canItem('HisAuditor', 'Consultar')
        },

        auditorModificar(){
            return this.$canItem('HisAuditor', 'Modificar')
        },

        auditorEliminar(){
            return this.$canItem('HisAuditor', 'Eliminar')
        }
    },

    methods: {

        clickCrud(action='create', item=null, index=null, meta=null) {
            this.$emit('click:crud', { action, item, index, meta })
        },

        changeTipoServicio(){
            this.form.IdEspecialidad = null
            this.form.IdServicio = null
            this.getData()
        },

        changeEspecialidades(){
            this.form.IdServicio = null
            this.getData()
        },

        updateItem({ action, item }){

            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.Id == item.Id)
                this.items.splice(index, 1)
            } else if(action=='edit'){
                const index = this.items.findIndex(x => x.Id == item.Id)
                this.items.splice(index, 1, item)
            }
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                
                this.pageCount = data.data.length==0? 0: data.meta.last_page
                this.loading = true
            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaHisList',
                }
                const {data} = await axios.get(`/his/common`, {params})
                this.meta = data
                this.meta.servicios = this.servicios
                this.meta.especialidades = this.especialidades
                this.meta.tiposServicio = this.tiposServicio
                
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingMeta = false
            }
        },

        selected(IdMedico){
            this.form.IdMedico = IdMedico
            this.getData()
        },

        sendConfirm(item){
            const message = `Está seguro de realizar el envío a HISMINSA?`
                this.$store.dispatch("SHOW_CONFIRM", {
                    title: "",
                    message: message,
                    callback: () => {
                        this.send(item)
                    },
                });
        },

        async send(item) {

            try {
                this.isSending = true
                const { data } = await axios.post(`${this.apiResource}/${item.Id}/send`)
                //console.log('data'+JSON.stringify(data));
                if(data.codigo == '0000' && data.mensaje==''){
                    this.$toast("success", 'Envío exitoso, cita generada:'+data.idCita);
                    this.updateItem({action: 'edit', item: data.His})
                }else{
                    this.$toast("info", data.mensaje)
                    console.log(JSON.stringify(data))
                } 

            } catch (error) {
                if(error.response && error.response.status == 422){
                    const errors = error.response.data.errors;
                    this.$toast('error', errors.message[0])
                }else this.$toast('error', error)
            } finally {
                this.isSending = false
            }
        },

        handelSelected(){

        }

    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
