<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <!-- <v-btn icon class="ml-3" :loading="loading">
                <v-icon @click="getData()">mdi-magnify</v-icon>
            </v-btn> -->
            <v-spacer></v-spacer>
            <!-- <v-btn color="info" small @click="consultaSIS()" class="mr-3"> Consulta SIS</v-btn> -->
            <v-btn color="primary" small @click="clickCrud('create', null, null)">
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-title>

        <v-card-text class="pa-0">
            <v-row class="pa-3 mb-3">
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
                <template v-slot:[`item.FechaHoraIngreso`]="{ item }" >
                    {{ item.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.LlegoAlServicio`]="{ item }" >
                    <v-icon color="green" v-if="item.LlegoAlServicio" small>mdi-check</v-icon>
                </template>

                <template v-slot:[`item.EstadoCuenta`]="{ item }" >
                    <v-chip small
                        :color="item.EstadoCuenta.Color"
                        :title="item.EstadoCuenta.Descripcion"
                        v-html="item.EstadoCuenta.Hide? 'Otro': item.EstadoCuenta.Descripcion"
                    ></v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="clickCrud('edit', item, index )" icon small title="Ver Admision">
                        <v-icon small>mdi-eye</v-icon>
                    </v-btn>
                    <v-btn @click="printInvoice(item)" icon small title="Ticket Admision">
                        <v-icon small>mdi-receipt</v-icon>
                    </v-btn>
                    <v-btn @click="printHistoria(item)" icon small title="HC.Emergencia">
                        <v-icon small>mdi-file</v-icon>
                    </v-btn>

                    <v-btn
                        v-if="item.Estancias.length < 2"
                        icon
                        @click="printPulsera(item.IdAtencion)"
                        small
                    >
                        <v-icon small>mdi-printer</v-icon>
                    </v-btn>
                    <v-menu bottom offset-y v-else>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon
                                class="ma-0"
                                v-bind="attrs"
                                v-on="on"
                                color="primary"
                                small
                            >
                                <!-- Estancias -->
                                <v-icon small>
                                    mdi-printer
                                </v-icon>
                                <!-- <v-icon right>
                                    mdi-arrow-down-drop-circle-outline
                                </v-icon> -->
                            </v-btn>
                        </template>
                        <v-list dense>
                        <v-list-item
                            v-for="(estancia, index) in item.Estancias"
                            :key="index"
                            @click="printPulsera(item.IdAtencion, estancia.IdEstancia)"
                        >
                            <v-list-item-title class="success--text">
                            <v-icon left x-small color="success"> mdi-printer </v-icon>
                            {{ estancia.Servicio }}
                            </v-list-item-title>
                        </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
        </v-card-text>


        <c-modal-report-view
            ref="don_mdl_rep_vw"
        ></c-modal-report-view>

    </v-card>
</template>

<script>
// import CModalReportView from "../../../../../../../resources/js/components/common/CModalReportView.vue";
export default {

    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ADMISION DE EMERGENCIA',
            loading: false,
            apiResource: 'hospitalizacion/admision',

            form: new Form({
                Fecha: this.$moment().format('YYYY-MM-DD'),
                // Fecha: null,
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
                { text: 'F.Ingreso', value: 'FechaHoraIngreso' },
                { text: 'Servicio Actual', value: 'ServicioActual' },
                { text: 'Llego AS', value: 'LlegoAlServicio' },
                { text: 'Pago Consulta', value: 'text' },
                { text: 'Tipo Numeracion', value: 'TipoNumeracion' },
                // { text: 'F.Egreso Adm', value: 'FechaEgresoAdministrativo' },
                { text: 'Plan', value: 'Plan' },
                { text: 'Estado', value: 'EstadoCuenta', align: 'center' },
                { text: 'Usuario', value: 'UsuarioCrea' },
                { text: '', value: 'actions', width: 140, align: 'center' },
            ],

            items: [],

            meta: { },

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,

            index: null,

            estanciaAction: null,

            estadosCuenta: [
                { IdEstado: 1, Descripcion: 'Abierto', Color: 'info', Hide: false },
                { IdEstado: 4, Descripcion: 'Pagado', Color: 'success', Hide: false },
                { IdEstado: 5, Descripcion: 'Cerrado', Color: 'grey', Hide: false },
                { IdEstado: 9, Descripcion: 'Anulado', Color: 'error', Hide: false },
                { IdEstado: 10, Descripcion: 'Alta médica', Color: 'success', Hide: false },
                { IdEstado: 11, Descripcion: 'Pendiente pago Seguros', Color: 'default', Hide: true },
                { IdEstado: 12, Descripcion: 'No llega al Servicio Hosp', Color: 'default', Hide: true },
                { IdEstado: 13, Descripcion: 'Cerrado automático', Color: 'default', Hide: true },
                { IdEstado: 14, Descripcion: 'Con Alta Adm,deuda y  Garante', Color: 'default', Hide: true },
                { IdEstado: 15, Descripcion: 'ReembolsoParcial', Color: 'default', Hide: true },
            ]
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

        printPulsera(idAtencion, idEstancia = null) {
            this.$refs.don_mdl_rep_vw.openModal(
                `/${this.apiResource}/print/${idAtencion}${
                idEstancia ? "?idEstancia=" + idEstancia : ""
                }`
            );
        },

        async consultaSIS() {
            try {
                const {data} = await this.form.get('/consulta-sis')
            } catch (error) {
                this.$toast('error', error.message)
            } finally {

            }
        },

        printInvoice(item) {
            const url = `/emergencia/admisiones/${item.IdAtencion}/bill`
            window.open(url,'_blank');
        },

        printHistoria(item) {
            const url = `/emergencia/admisiones/${item.IdAtencion}/historia`
            window.open(url,'_blank');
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
                const {data} = await this.form.get('/emergencia/admisiones', {params})
                this.items = data.data.map(item => {
                    const estado = this.estadosCuenta.find(x => x.IdEstado == item.IdEstadoCuenta) || {}
                    item.EstadoCuenta = estado
                    return item
                })
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            // console.log(action, item, index)
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdPaciente==item.IdPaciente)
                this.items.splice(index, 1, item)
            }else{
                this.clearFiltro()
            }
        },
    }
}
</script>

<style>

</style>
