<template>
    <v-card outlined class="mt-2">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <v-btn icon class="ml-3" color="primary" @click="clearFiltro()">
                <v-icon >mdi-magnify</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
        </v-card-title>

        <v-card-text class="pa-0">
            <v-row class="pa-3 mb-3">
                <!-- Fecha -->
                <!-- <v-col cols="12" sm="6" md="4">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Fecha"
                        v-model="form.Fecha"
                        hide-details="auto"
                        :error="form.errors.has('Fecha')"
                        :error-messages="form.errors.get('Fecha')"
                        @change="getData()"
                    ></v-text-field>
                </v-col> -->

                <!-- IdServicio -->
                <!-- <v-col cols="12" sm="6" md="4">
                    <v-autocomplete dense outlined clearable
                        :items="serviciosEmergencia"
                        label="Servicio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col> -->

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
                                    @search="getData()"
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
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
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
                        sessiones
                    </v-btn>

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

        <TerapiaSessiones ref="TerapiaSessiones" @submited="handleTerapiaSesiones" />
    </v-card>
</template>

<script>
import {mapState} from 'vuex'
import TerapiaSessiones from '../components/TerapiaOrden/TerapiaSessiones.vue'

export default {
    components: {
        TerapiaSessiones
    },
    data() {
        return {
            icon: 'mdi-file',
            title: 'ORDENES - TERAPIAS',
            loading: false,
            pageCount: 0,
            itemsPerPage: 10,
            apiResource: '/externa/terapias/ordenes',

            form: new Form({
                Fecha: this.$moment().format('YYYY-MM-DD'),
                // Fecha: null,
                BuscarPor: 'NroOrden',
                BuscarTexto: null,
                IdServicio: null,
                page: 1,
            }),

            filtros: [
                { text: 'Orden', value: 'NroOrden' },
                { text: 'Cuenta', value: 'NroCuenta' },
                { text: 'Documento', value: 'NroDocumento' },
            ],

            headers: [
                { text: 'Orden', value: 'IdOrden' },
                { text: 'Cuenta', value: 'IdCuenta' },
                { text: 'F.Registro', value: 'Fecha' },
                { text: 'Tipo', value: 'TipoTerapia' },
                { text: 'Terapia', value: 'Terapia' },
                { text: 'Progreso', value: 'Progreso', align: 'center' },
                { text: 'Estado', value: 'EstadoText', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Medico', value: 'Medico' },
                { text: 'Servicio', value: 'Servicio' },
                { text: '', value: 'actions', width: 80, align: 'center' },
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
                const index = this.items.findIndex(x => x.IdOrden == item.IdOrden)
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

    /* work with scoped */
    /* /deep/ .v-input__prepend-outer {
        margin-top: 0px !important;
    } */
</style>
