<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{icon}}</v-icon>
                        {{ title }} 
                        <v-btn icon class="ml-3" :loading="loading">
                            <v-icon @click="getData()">mdi-magnify</v-icon>
                        </v-btn>
                        <v-spacer></v-spacer>
                        <v-btn color="primary" small @click="clickCrud('create', null, null)">
                            <v-icon left>mdi-plus</v-icon>
                            Nuevo
                    </v-btn>
                </v-col>

                <!-- fitro -->
                <v-col cols="12">
                    <v-row>
                        <!-- Fecha -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense clearable
                                type="date"
                                label="Fecha"
                                v-model="form.Fecha"
                                hide-details="auto"
                                :error="form.errors.has('Fecha')"
                                :error-messages="form.errors.get('Fecha')"
                                @change="getData()"
                            ></v-text-field>
                        </v-col>

                        <!-- NroCuenta -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="N° Cuenta"
                                v-model="form.NroCuenta"
                                hide-details="auto"
                                :error="form.errors.has('NroCuenta')"
                                :error-messages="form.errors.get('NroCuenta')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>

                        <!-- NroDocumento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="N° Documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>

                        <!-- NroHistoriaClinica -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="N° Historia"
                                v-model="form.NroHistoriaClinica"
                                hide-details="auto"
                                :error="form.errors.has('NroHistoriaClinica')"
                                :error-messages="form.errors.get('NroHistoriaClinica')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>

                        <!-- ApellidosNombres -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="Apellidos"
                                v-model="form.ApellidosNombres"
                                hide-details="auto"
                                :error="form.errors.has('ApellidosNombres')"
                                :error-messages="form.errors.get('ApellidosNombres')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>

                        <!-- IdServicio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                type="search"
                                label="Servicio"
                                v-model="form.IdServicio"
                                hide-details="auto"
                                :error="form.errors.has('IdServicio')"
                                :error-messages="form.errors.get('IdServicio')"
                                @search="getData()"
                            ></v-select>
                        </v-col>

                    </v-row>
                </v-col>
            </v-row>
        </v-card-title>

        <v-card-text>
            <v-data-table
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                :loading="loading"
                :options.sync="options"
                :server-items-length="totalItems"
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.FechaIngreso`]="{ item }" >
                    {{ item.FechaIngreso | moment('DD/MM/YYYY') }}
                </template>

                <template v-slot:[`item.FechaEgreso`]="{ item }" >
                    {{ item.FechaEgreso? ( $moment(item.FechaEgreso).format('DD/MM/YYYY')): '' }}
                </template>

                <template v-slot:[`item.LlegoAlServicio`]="{ item }" >
                    <!-- {{ item.LlegoAlServicio }} -->
                    <v-icon color="green" v-if="item.LlegoAlServicio" small>mdi-check</v-icon>
                    <!-- ({{ item.NroEstancias }}) -->
                </template>
                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="clickCrud('edit', item, index )" icon small>
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>

                    <v-menu top>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn color="info" dark small outlined
                                v-bind="attrs"
                                v-on="on"
                            >
                                Opciones
                            </v-btn>
                        </template>

                        <v-list>
                            <v-list-item @click="clickCrud('edit', item, index )">
                                <v-list-item-title>Admision</v-list-item-title>
                            </v-list-item>
                            
                            <v-list-item @click="openEstanciaForm('create', item, index)"
                                v-if="item.LlegoAlServicio"
                            >
                                <v-list-item-title>Iniciar Transferencia.</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="openEstanciaForm('receive', item, index)"
                                v-if="!item.LlegoAlServicio"
                            >
                                <v-list-item-title>Recibir Transferencia.</v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="$router.push({name: 'emer.consulta', params: { id: item.IdAtencion }, query: { p: item.IdPaciente } })">
                                <v-list-item-title>Consulta Medica</v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="$router.push({name: 'emer.estancias', params: { id: item.IdAtencion } })">
                                <v-list-item-title>Estancias</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                        
                </template>
            </v-data-table>
        </v-card-text>

        <EstanciaForm ref="EstanciaForm" @submit="handleEstanciaForm" />
    </v-card>
</template>

<script>
import EstanciaForm from './../Estancia/EstanciaForm.vue'

export default {
    components: {
        EstanciaForm,
    },

    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ANTENCIONES - EMERGENCIA',
            loading: false,

            form: new Form({
                // Fecha: this.$moment().format('YYYY-MM-DD'),
                Fecha: null,
                NroCuenta: null,
                NroDocumento: null,
                NroHistoriaClinica: null,
                ApellidosNombres: null,
                IdServicio: null,
            }),

            headers: [
                { text: 'N° Cuenta', value: 'IdCuentaAtencion' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Historia', value: 'NroHistoriaClinica' },
                // { text: 'F.Nacimiento', value: 'FechaNacimiento' },
                { text: 'F.Ingreso', value: 'FechaIngreso' },
                { text: 'F.Egreso', value: 'FechaEgreso' },
                { text: 'Servicio Actual', value: 'ServicioActual' },
                { text: 'Llego AS', value: 'LlegoAlServicio' },
                { text: 'Pago Consulta', value: 'text' },
                { text: 'Tipo Numeracion', value: 'TipoNumeracion' },
                // { text: 'F.Egreso Adm', value: 'FechaEgresoAdministrativo' },
                { text: 'Plan', value: 'Plan' },
                { text: 'Usuario', value: 'text' },
                { text: '', value: 'actions' },
            ],

            items: [],

            meta: { },

            options: {
                page: 1,
                itemsPerPage: 5,
            },
            totalItems: 0,

            index: null,

            estanciaAction: null,
        }
    },

    watch: {
        options: {
            deep: true,
            handler () {
                this.getData()
            },
        },
    },

    mounted() {
        // this.getData()
        // this.clickCrud('create', null, null)
    },

    methods: {
        openConsultaForm(item, index) {
            alert('Abrir formulario de consulta')
        },

        async openEstanciaForm(action='create', item, index) {
            this.index = index
            this.estanciaAction = action
            const estancia = await this.getEstancia(item.IdUltimaEstancia)
            const config = {
                IdTipoServicio: estancia.IdTipoServicio,
                IdEspecialidad: estancia.IdEspecialidad,
                IdAtencion: item.IdAtencion,
            }
            this.$refs.EstanciaForm.openForm({action, item: estancia, index: null, config})
        },

        handleEstanciaForm(data) {
            console.log('handleEstanciaForm', data)
        },

        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', {action, item, index})
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.options.page = 1
            this.getData()
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.options.page,
                    itemsPerPage: this.options.itemsPerPage,
                }
                const {data} = await this.form.get('/emergencia/atenciones', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            console.log(action, item, index)
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdPaciente==item.IdPaciente)
                this.items.splice(index, 1, item)
            }else{
                this.clearFiltro()
            }
        },

        async getEstancia(IdEstancia) {
            try {
                this.loadingEstancia = true
                const {data} = await this.form.get(`/emergencia/estancias/${IdEstancia}`)
                return data.data
            } catch (error) {
                this.$toast('error', error.message)
                return null
            } finally {
                this.loadingEstancia = false
            }
        },
    }
}
</script>

<style>

</style>
