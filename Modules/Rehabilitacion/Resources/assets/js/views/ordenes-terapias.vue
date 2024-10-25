<template>
    <v-card>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <!-- <v-btn icon class="ml-3" color="primary" @click="clearFiltro()">
                <v-icon >mdi-magnify</v-icon>
            </v-btn> -->
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="10" sm="8" md="6">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar Filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @search="getData()"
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
                <v-col cols="2" md="2" sm="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" sm="12" md="12" class="mb-2">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.Fecha`]="{ item }" >
                            {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template v-slot:[`item.Paciente`]="{ item }">
                            {{ item.Paciente | capitalize }}
                        </template>

                        <template v-slot:[`item.Medico`]="{ item }">
                            {{ item.Medico | capitalize }}
                        </template>

                        <template v-slot:[`item.EstadoText`]="{ item }" >
                            <v-chip x-small v-if="item.EstadoText=='FINALIZADO'" color="success">{{ item.EstadoText }}</v-chip>
                            <v-chip x-small v-else>{{ item.EstadoText }}</v-chip>
                        </template>

                        <template v-slot:[`item.EstadoCuenta`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.EstadoCuentaColor"
                            >{{item.EstadoCuenta}}</v-chip>
                        </template>

                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn x-small rounded outlined
                                color="info"
                                @click="$refs.TerapiaSessiones.open(item)"
                            >
                                Sesiones
                            </v-btn>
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
                        v-model="form.page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>


        </v-card-text>

        <!-- <v-card-actions>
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
        </v-card-actions> -->

        <TerapiaSessiones ref="TerapiaSessiones" @submited="handleTerapiaSesiones" />
    </v-card>
</template>

<script>
import {mapState} from 'vuex'
import TerapiaSessiones from './../components/OrdenTerapia/TerapiaSessiones.vue'

export default {
    components: {
        TerapiaSessiones
    },
    data() {
        return {
            icon: 'mdi-file',
            title: 'ÓRDENES - TERAPIAS',
            loading: false,
            pageCount: 0,
            itemsPerPage: 10,
            apiResource: '/rehabilitacion/ordenes/terapias',

            form: new Form({
                Fecha: this.$moment().format('YYYY-MM-DD'),
                BuscarPor: 'NroOrden',
                BuscarTexto: null,
                page: 1,
            }),

            filtros: [
                { text: 'N° Orden', value: 'NroOrden' },
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NroDocumento' },
            ],

            headers: [
                { text: 'N° Orden', value: 'IdOrdenTerapia', align: 'center' },
                { text: 'N° Cuenta', value: 'IdCuenta', align: 'center' },
                { text: 'Fecha Registro', value: 'Fecha', align: 'center' },
                { text: 'Terapia', value: 'Terapia', align: 'center' },
                { text: 'Progreso', value: 'Progreso', align: 'center' },
                { text: 'Estado', value: 'EstadoText', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Médico', value: 'Medico' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            items: [],
            totalItems: 0,

            meta: { servicios: [] },

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 1)
        }
    },

    mounted() {
        this.getData()
    },

    methods: {

        handleTerapiaSesiones({action, item}) {
            // console.log('handleTerapiaSesiones', data)
            if(action == 'edit') {
                const index = this.items.findIndex(x => x.IdOrdenTerapia == item.IdOrdenTerapia)
                this.items.splice(index, 1, item)
            }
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
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
                this.pageCount = data.meta.last_page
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
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
