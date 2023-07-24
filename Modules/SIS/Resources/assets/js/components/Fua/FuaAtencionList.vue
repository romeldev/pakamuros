<template>
    <v-card outlined class="mt-2">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <!-- <v-btn small rounded class="primary" @click="clickCrud('create')">
                <v-icon>mdi-plus</v-icon>
                Nuevo
            </v-btn> -->
        </v-card-title>

        <v-card-text class="pa-0">
            <v-row class="pa-3 mb-3">
                <!-- IdTipoServicio -->
                <v-col cols="12" sm="6" md="2">
                    <v-select dense outlined
                        :items="tiposServicios"
                        label="Tipo Servicio"
                        v-model="form.IdTipoServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoServicio')"
                        :error-messages="form.errors.get('IdTipoServicio')"
                        @change="changeTipoServicio"
                    ></v-select>
                </v-col>

                <!-- IdServicio -->
                <v-col cols="12" sm="6" md="3">
                    <v-autocomplete dense outlined clearable
                        :items="serviciosPorTipo"
                        label="Servicio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>

                <!-- Fecha -->
                <v-col cols="12" sm="6" md="3">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Fecha"
                        v-model="form.Fecha"
                        hide-details="auto"
                        :error="form.errors.has('Fecha')"
                        :error-messages="form.errors.get('Fecha')"
                        @keypress.enter="getData()"
                    ></v-text-field>
                </v-col>

                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @search="getData()"
                        class="input-prepend"
                        append-outer-icon="mdi-magnify"
                        @click:append-outer="getData()"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    placeholder="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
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


                <template v-slot:[`item.Paquete`]="{ item }" >
                    <div v-if="item.NroFua">
                        <v-icon
                            v-if="item.FuaResumen.EstadoEnvio"
                            :color="`#${item.FuaResumen.EstadoEnvio.Color}`"
                            :title="item.FuaResumen.EstadoEnvio.Descripcion + (item.FuaResumen.RespuestaEnvio? `: ${item.FuaResumen.RespuestaEnvio}`: '')"
                        >
                            {{ item.FuaResumen.EstadoEnvio.Icon }}
                        </v-icon>

                        <v-chip small label dark
                            v-if="item.FuaResumen.EstadoPaquete"
                            :color="`#${item.FuaResumen.EstadoPaquete.Color}`"
                            @click="showConsultaestado(item)"
                        >
                            {{ item.FuaResumen.EstadoPaquete.Descripcion }}
                        </v-chip>   
                    </div>
                </template>

                <template v-slot:[`item.FechaAtencion`]="{ item }" >
                    {{ item.FechaAtencion | moment('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.ApellidosNombres`]="{ item }" >
                    {{ `${item.ApellidosNombres}  (H: ${item.NroHistoria})` }}
                </template>
                <!-- <template v-slot:[`item.NroFua`]="{ item }" >
                    <v-btn rounded x-small outlined v-if="item.NroFua==null" @click="clickCrud('create', item)">
                        Generar
                    </v-btn>
                    <v-btn rounded x-small outlined color="info" v-else @click="clickCrud('show', item)">
                        {{ item.NroFua }}
                    </v-btn>
                </template> -->
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list>
                            <v-list-item @click="clickCrud('create', item)">
                                <v-list-item-title>
                                    <v-icon left>mdi-auto-fix</v-icon>
                                    Generar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('show', item)">
                                <v-list-item-title>
                                    <v-icon left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item)">
                                <v-list-item-title>
                                    <v-icon left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickCrud('delete', item)">
                                <v-list-item-title class="error--text">
                                    <v-icon left color="error">mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generateReport(item)">
                                <v-list-item-title>
                                    <v-icon left>mdi-receipt</v-icon>
                                    Imprimir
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
                    v-model="form.itemsPerPage"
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

        <ConsultaPaquete ref="ConsultaPaquete" />
    </v-card>
</template>

<script>
import {mapState} from 'vuex'
import ConsultaPaquete from './ConsultaPaquete.vue'

export default {
    components: {
        ConsultaPaquete,
    },

    data() {
        return {
            icon: 'mdi-table',
            title: 'FUA - ANTENCIONES',
            loading: false,
            apiResource: '/sis/fua-atenciones',
            pageCount: 0,

            form: new Form({
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
                IdTipoServicio: 1, // ConsultaExterna
                IdServicio: 160, // CE CIRUGIA GENERAL 1 HGJ
                Fecha: null,
                page: 1,
                itemsPerPage: 10,
            }),

            filtros: [
                { text: 'Cuenta', value: 'NroCuenta' },
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Historia', value: 'NroHistoria' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            headers: [
                { text: 'F.Atencion', value: 'FechaAtencion', width: 160 },
                { text: 'Cuenta', value: 'IdCuenta', width: 120 },
                { text: 'Documento', value: 'NroDocumento', width: 120 },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'FUA', value: 'NroFua', width: 180, align: 'center' },
                { text: 'Paquete', value: 'Paquete' },
                { text: '', value: 'actions', align: 'center' },
            ],

            items: [],
            totalItems: 0,

            options: {
                page: 1,
            },
            totalItems: 0,

            tiposServicios: [
                { value: 1, text: 'Consulta Externa' },
                { value: 2, text: 'Emergencia' },
                { value: 3, text: 'Hospitalizacion' },
            ]
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,

            serviciosPorTipo() {
                return this.servicios.filter(servicio => servicio.IdTipoServicio == this.form.IdTipoServicio)
            }
        }),

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 2)
        },
    },

    mounted() {
        this.startSocket()
        this.getData()
    },

    beforeDestroy() {
        this.finishSocket()
    },

    methods: {
        generateReport(item) {
            window.open(`/sis/fua-atencion/${item.IdFuaAtencion}/report`,'_blank');
        },

        startSocket() {
            Echo.private('auth').listen('.paquete-consultado', (e) => {
                const data = e.payload
                // console.log(data)
                this.items.forEach(item => {
                    if(item.FuaResumen.IdResumen===data.IdResumen){
                        item.FuaResumen.EstadoEnvio = data.EstadoEnvio
                        item.FuaResumen.EstadoPaquete = data.EstadoPaquete
                        item.FuaResumen.NombrePaquete = data.NombrePaquete
                    }
                })
            })
        },

        finishSocket() {
            Echo.leave("auth");
        },

        handleClickCrud({action , item}){
            this.$refs.FuaAtencionForm.open({action, item})
        },

        handleVerified(data) {
            this.$refs.FuaAtencionForm.open({action: 'create', item: null, payload: data})
        },

        showConsultaestado(item){
            this.$refs.ConsultaPaquete.open(item)
        },


        changeTipoServicio() {
            this.form.IdServicio = null
            this.getData()
        },

        clickCrud(action='create', item=null, index=null){
            this.$emit('click:crud', {action, item, index})
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.getData()
        },

        async getData(resetPage=true) {

            if(resetPage) this.form.page = 1

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item}){
            const atenciones = item

            atenciones.forEach( atencion => {
                const index = this.items.findIndex(x => x.IdAtencion==atencion.IdAtencion)
                this.items.splice(index, 1, atencion)
            })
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

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }

    /* work with scoped */
    /* /deep/ .v-input__prepend-outer {
        margin-top: 0px !important;
    } */
</style>
