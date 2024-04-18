<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="900"
    >
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon tabindex="-1">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdTipoServicio -->
                    <v-col cols="12" sm="4">
                        <v-select dense outlined
                            clearable
                            :items="_tiposServicios"
                            label="Tipo de servicio"
                            v-model="form.IdTipoServicio"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoServicio')"
                            :error-message="form.errors.get('IdTipoServicio')"
                            @change="() => {
                                form.IdServicio = null
                                getData()
                            }"
                        ></v-select>
                    </v-col>
                    <!-- IdServicio -->
                    <v-col cols="12" sm="8">
                        <v-autocomplete dense outlined
                            clearable
                            :items="_servicios"
                            label="Servicio"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            :error="form.errors.has('IdServicio')"
                            :error-message="form.errors.get('IdServicio')"
                            @change="getData()"
                        ></v-autocomplete>
                    </v-col>

                    <!-- Fecha -->
                    <v-col cols="12" sm="6" md="3">
                        <v-text-field dense outlined
                            clearable
                            type="date"
                            label="Fecha"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-message="form.errors.get('Fecha')"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <!-- BuscarTexto -->
                    <v-col cols="12" sm="6" md="6">
                        <v-text-field dense outlined
                            type="search"
                            placeholder="Buscar Filtro"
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
                    <!-- Buscar -->
                    <v-col cols="12" sm="6" md="3">
                        <v-btn class="info" @click="getData()">
                            BUSCAR
                        </v-btn>
                    </v-col>
                </v-row>
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    disable-filtering
                    disable-sort
                    disable-pagination
                    hide-default-footer
                    mobile-breakpoint="0"
                >
                    <template v-slot:[`item.select`]="{ item }" >
                        <v-btn icon @click="selectItem(item)" title="Seleccionar" v-if="!item.IdProgramacion">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>

                        <v-btn icon color="success" title="Programada" v-else @click="$toast('warning', 'La cuenta ya esta programada')">
                            <v-icon>mdi-calendar-check</v-icon>
                        </v-btn>
                    </template>
                    <template v-slot:[`item.FechaHoraIngreso`]="{ item }" >
                        {{  item.FechaHoraIngreso? $moment(item.FechaHoraIngreso).format('DD/MM/YYYY HH:mm A'): ''}}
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
import { mapState } from 'vuex'
export default {
    data() {
        return {
            icon: 'mdi-build',
            title: 'Buscar Cuenta',
            apiResource: '/cqx/programaciones/buscar/cuentas',
            loading: false,
            dialog: false,

            form: new Form({
                Fecha: null,
                BuscarPor: 'NumeroHistoria',
                BuscarTexto: null,

                IdTipoServicio: 3,
                IdServicio: null,
            }),


            headers: [
                { value: 'select', text: '', width: 40 },
                { text: 'Cuenta', value: 'IdCuenta' },
                { text: 'N° Historia', value: 'NumeroHistoria' },
                { text: 'N° Archivo', value: 'NumeroArchivo' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Medico', value: 'Medico' },
                { text: 'F.Ingreso', value: 'FechaHoraIngreso' },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia', value: 'NumeroHistoria' },
                { text: 'N° Archivo', value: 'NumeroArchivo' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],
        }
    },

    computed: {
        ...mapState({
            tiposServicios: state => state.repo.maestras.tiposServicios,
            servicios: state => state.repo.maestras.servicios,
        }),

        _tiposServicios() {
            return this.tiposServicios.filter(x => [1,2,3].includes(x.IdTipoServicio))
        },

        _servicios() {
            const items = this.servicios.filter(x => [1,2,3].includes(x.IdTipoServicio))
            if(this.form.IdTipoServicio == null){
                return items
            }else {
                return items.filter(x => x.IdTipoServicio == this.form.IdTipoServicio)
            }
        },
    },

    methods: {
        selectItem(data) {
            this.$emit('select', data)
            this.close()
        },

        async open(data) {
            this.dialog = true

            if(data.Fecha){
                this.form.Fecha = this.$moment(data.Fecha).format('YYYY-MM-DD')
            }else {
                this.form.Fecha = this.$moment().format('YYYY-MM-DD')
            }

            if(data.NumeroHistoria){
                this.form.BuscarPor = 'NumeroHistoria'
                this.form.BuscarTexto = data.NumeroHistoria
            }else {
                this.form.BuscarPor = 'NumeroHistoria'
                this.form.BuscarTexto = null
            }

            if(data.Fecha || data.NumeroHistoria) {
                this.getData()
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.items = []
            this.pageCount = 0
            this.page = 1
            this.dialog = false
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
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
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
