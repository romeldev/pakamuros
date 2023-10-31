<template>
    <v-card outlined class="mt-2">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <!-- <v-btn icon class="ml-3" :loading="loading">
                <v-icon @click="getData()">mdi-magnify</v-icon>
            </v-btn> -->
            <v-spacer></v-spacer>
            <!-- <v-btn color="info" small @click="consultaSIS()" class="mr-3"> Consulta SIS</v-btn> -->
            <v-btn color="primary" small @click="clickCrud('create', null, null)" rounded>
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-title>

        <v-card-text class="pa-0">
            <v-row class="pa-3 mb-3">
                <!-- TipoFecha -->
                <v-col cols="12" sm="6" md="2">
                    <v-select dense clearable
                        :items="['Ingreso', 'Egreso']"
                        label="Tipo Fecha"
                        v-model="form.TipoFecha"
                        hide-details="auto"
                        :error="form.errors.has('TipoFecha')"
                        :error-messages="form.errors.get('TipoFecha')"
                    ></v-select>
                </v-col>
                <!-- Fecha -->
                <v-col cols="12" sm="6" md="2">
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
                    <v-autocomplete dense
                        :items="serviciosEmergencia"
                        label="Servicio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        @change="getData()"
                    ></v-autocomplete>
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
                <template v-slot:[`item.FechaHoraIngreso`]="{ item }" >
                    {{ item.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.LlegoAlServicio`]="{ item }" >
                    <v-icon color="green" v-if="item.LlegoAlServicio" small>mdi-check</v-icon>
                </template>

                <template v-slot:[`item.EstadoCuenta`]="{ item }" >
                    <v-chip x-small dark
                        :color="item.EstadoCuentaColor"
                    >{{item.EstadoCuenta}}</v-chip>
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small dark
                        :color="item.EstadoColor"
                    >{{item.Estado}}</v-chip>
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
                        <v-icon small>mdi-watch</v-icon>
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
                                <v-icon small>mdi-watch</v-icon>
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
                v-model="form.page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions>
            <BrazaleteDoc ref="don_mdl_rep_vw" />
    </v-card>
</template>

<script>
import {mapState} from 'vuex'
import BrazaleteDoc from "@moduleHosp/components/admision/BrazaleteDoc";

export default {
    components: { BrazaleteDoc },
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ADMISION DE EMERGENCIA',
            loading: false,
            apiResource: 'hospitalizacion/admision',

            form: new Form({
                Fecha: this.$moment().format('YYYY-MM-DD'),
                NroCuenta: null,
                NroDocumento: null,
                NroHistoriaClinica: null,
                ApellidosNombres: null,
                IdServicio: null,
                page: 1,

                TipoFecha: 'Ingreso',
            }),

            pageCount: 0,
            itemsPerPage: 10,

            headers: [
                { text: 'N° Cuenta', value: 'IdCuentaAtencion' },
                { text: 'F.Ingreso', value: 'FechaHoraIngreso' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Historia', value: 'NroHistoriaClinica' },
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Servicio Actual', value: 'ServicioActual' },
                { text: 'Llego AS', value: 'LlegoAlServicio' },
                { text: 'Tipo Numeracion', value: 'TipoNumeracion' },
                { text: 'Plan', value: 'Plan' },
                { text: 'C.Estado', value: 'EstadoCuenta', align: 'center' },
                { text: 'A.Estado', value: 'Estado', align: 'center' },
                { text: 'Usuario', value: 'UsuarioCrea' },
                { text: '', value: 'actions', width: 140, align: 'center' },
            ],

            items: [],

            meta: { },

            index: null,
        }
    },

    mounted() {
        this.startSocket()
        this.getData()
    },

    beforeDestroy() {
        this.finishSocket()
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 2)
        }
    },

    methods: {
        startSocket() {
            Echo.private('auth').listen('.nuevo-triaje', (e) => {
                const data = e.payload
                this.$play();
                this.$toast('info', `Nuevo triaje registrado. Codigo: ${data.IdTriaje}`, {
                    timeout: 5000,
                })
            })
        },

        finishSocket() {
            Echo.leave("auth");
        },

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
            this.getData()
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get('/emergencia/admisiones', {params})
                this.items = data.data
                this.pageCount = data.meta.last_page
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
