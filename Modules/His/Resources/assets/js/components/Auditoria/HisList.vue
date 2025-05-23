<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn rounded class="ml-1" small icon color="primary"
                @click="$refs.SeleccionarAtencion.open()">
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>

            <v-btn small color="primary"
                @click="$refs.ListarPeriodos.open()"
            >
                <v-icon left>mdi-calendar-blank-multiple</v-icon>
                Listar Periodos
            </v-btn>
            <v-btn small color="primary" class="ml-2"
                @click="$refs.ConsultarPeriodo.open()"
            >
                <v-icon left>mdi-calendar-outline</v-icon>
                Consultar Periodo
            </v-btn>
            <!-- <v-btn small color="primary" rounded class="ml-3"
                @click="$refs.SeleccionarAtencion.open()"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn> -->

        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="8" md="4" lg="3">
                    <v-text-field dense outlined
                        type="search"
                        label="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    label="Filtro"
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
                <!-- Desde -->
                <v-col cols="12" sm="4" md="4" lg="3">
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
                <v-col cols="12" sm="6" md="4" lg="3">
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
                <v-col cols="12" sm="6" md="3" lg="3">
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

                <v-col cols="12" sm="6" md="3" lg="2">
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
                <v-col cols="12" sm="6" md="3" lg="3">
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
                <v-col cols="12" sm="6" md="3" lg="3">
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

                <v-col cols="10" sm="5" md="6" lg="3">
                    <CBuscadorMedico @selected="selected" />
                </v-col>
                <v-col cols="2" sm="1" md="1" lg="1">
                    <v-btn class="primary right" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" sm="12" md="12">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded mb-2 mt-2"
                    >   
                        <template v-slot:[`item.Cuenta`]="{ item }" >
                            {{ item.Cuenta }}
                            <v-icon color="firma" v-if="item.HojaHis.IsSigned">mdi-seal-variant</v-icon>
                        </template>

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

                            <v-btn title="VER TRAMA" icon small @click="$refs.ViewTrama.open(item.Id)" v-if="item.Estado.Id == '2'">
                                <v-icon small class="success--text">mdi-code-json</v-icon>
                            </v-btn>
                        </template>

                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <template>
                                <v-btn title="ENVIAR A HISMINSA" icon small @click="sendConfirm(item)" v-if="item.Estado.Id == '2'">
                                    <v-icon class="warning--text" size="24">mdi-file-send</v-icon>
                                </v-btn>
                            </template>
                            <v-menu offset-y v-if="auditorConsultar || auditorModificar || auditorEliminar">
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    
                                    <v-list-item @click="clickCrud('show', item, index)" v-if="auditorConsultar">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>

                                    <v-list-item @click="clickCrud('edit', item, index)" v-if="auditorModificar && !(item.Estado.Id == estadoEnviado || item.IdCitaMinsa)">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>

                                    <v-list-item @click="clickCrud('delete', item, index)" v-if="auditorEliminar && !(item.Estado.Id == estadoEnviado || item.IdCitaMinsa)">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>

                                    <v-list-item @click="clickCrud('delete-send', item, index)" v-if="auditorEliminar && item.Estado.Id == estadoEnviado && item.IdCitaMinsa">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-folder-remove</v-icon>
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
                //{ text: 'ID', value: 'Id', align: 'center' },
                { text: 'N° Cuenta', value: 'Cuenta', align: 'center' },
                { text: 'Fecha Atención', value: 'FechaIngreso', align: 'center' },
                { text: 'Consultorio', value: 'Servicio' },
                { text: 'Asegurado', value: 'Paciente' },
                { text: 'F. Creación', value: 'FechaCrea', align: 'center' },
                //{ text: 'Digitador', value: 'UsuarioCrea' },
                { text: 'Usuario Atiende', value: 'Atiende' },
                
                { text: 'ID Cita Minsa', value: 'IdCitaMinsa', align: 'center'},
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],
            estadoEnviado: 3,

            synchronizing: [],

            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia', value: 'NroHistoria' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Cita Minsa', value: 'IdCitaMinsa' },
            ],

            loadingMeta: false,
            meta: {
                servicios: [],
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
            const message = `¿Está seguro de realizar el envío a HISMINSA?`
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
                if(data.success && data.His?.IdCitaMinsa){
                    this.$toast("success", `${data.message} cita generada: ${data.His.IdCitaMinsa}`);
                    this.updateItem({action: 'edit', item: data.His})
                }else{
                    this.$toast("info", data.message)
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

    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
