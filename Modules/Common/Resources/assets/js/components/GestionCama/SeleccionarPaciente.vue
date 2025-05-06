<template>
    <v-dialog
        v-model="dialog"
        scrollable width="1000"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}

                <v-chip v-if="cama" label class="ml-3 warning">
                    <v-icon left dark>mdi-bed-empty</v-icon>
                    {{  cama.Tipo.toUpperCase() }} - {{ cama.Codigo }}
                </v-chip>

                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <!-- Filtro -->
                    <v-col cols="12" sm="6">
                                <v-autocomplete dense outlined
                                    :items="tiposServicios"
                                    item-text="Descripcion"
                                    item-value="IdTipoServicio"
                                    label="Tipo de servicio"
                                    v-model="form.IdTipoServicio"
                                    hide-details="auto"
                                    @change="() => {
                                        form.IdServicio = null
                                    }"
                                ></v-autocomplete>
                            </v-col>
                            <!-- IdServicio -->
                            <v-col cols="12" sm="6">
                                <v-autocomplete clearable dense outlined
                                    :items="_servicios"
                                    item-text="Nombre"
                                    item-value="IdServicio"
                                    label="Servicio"
                                    v-model="form.IdServicio"
                                    hide-details="auto"
                                ></v-autocomplete>
                            </v-col>
                            <!-- BuscarPor -->
                            <v-col cols="5" sm="6" md="3">
                                <v-select dense outlined
                                    :items="opcionesBuscar"
                                    label="Buscar por"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                ></v-select>
                            </v-col>
                            <!-- BuscarTexto -->
                            <v-col cols="7" sm="6" md="3">
                                <v-text-field clearable dense outlined
                                    label="Buscar texto"
                                    v-model="form.BuscarTexto"
                                    hide-details="auto"
                                ></v-text-field>
                            </v-col>
                            <!-- CambiarCama -->
                            <v-col cols="5" sm="6" md="3">
                                <v-switch clearable dense outlined
                                    inset
                                    true-value="1"
                                    false-value="0"
                                    label="Cambiar cama"
                                    v-model="form.CambiarCama"
                                    hide-details="auto"
                                    class="mt-1"
                                    @change="getData()"
                                ></v-switch>
                            </v-col>

                            <!-- Actions -->
                            <v-col cols="2" sm="2" md="2">
                                <v-btn @click="getData()" fab small hide-details="auto" dark class="primary" title="BUSCAR"><v-icon>mdi-magnify</v-icon></v-btn>
                            </v-col>

                    <!-- Atenciones -->
                    <v-col cols="12" sm="12">
                                <v-data-table dense
                                    :headers="headers"
                                    :items="items"
                                    :loading="loading"
                                    disable-filtering
                                    disable-pagination
                                    disable-sort
                                    class="elevation-2 rounded"
                                    hide-default-footer
                                >   
                                    <template v-slot:[`item.ConOxigeno`]="{ item }">
                                        <div class="d-flex justify-center">
                                            <v-radio-group row dense
                                                v-model="item.ConOxigeno" 
                                                hide-details 
                                                class="mt-0 pt-0"
                                                :error="form.errors.has('ConOxigeno')"
                                                :error-messages="form.errors.get('ConOxigeno')"
                                                @change="updateOxigeno(item)"
                                            >
                                                <v-radio
                                                    :value="true"
                                                    label="Sí"
                                                    color="primary"
                                                ></v-radio>
                                                <v-radio
                                                    :value="false"
                                                    label="No"
                                                    color="primary"
                                                ></v-radio>
                                            </v-radio-group>
                                        </div>
                                    </template>

                                    <template v-slot:[`item.ConVentilador`]="{ item }">
                                        <div class="d-flex justify-center">
                                            <v-radio-group 
                                                v-model="item.ConVentilador" 
                                                hide-details row dense
                                                class="mt-0 pt-0"
                                                :error="form.errors.has('ConVentilador')"
                                                :error-messages="form.errors.get('ConVentilador')"
                                                @change="updateVentilador(item)"
                                            >
                                                <v-radio
                                                    :value="true"
                                                    label="Sí"
                                                    color="primary"
                                                ></v-radio>
                                                <v-radio
                                                    :value="false"
                                                    label="No"
                                                    color="primary"
                                                ></v-radio>
                                            </v-radio-group>
                                        </div>
                                    </template>
                                    <template v-slot:[`item.ApellidosNombres`]="{ item }" >
                                        {{ `${item.NumeroHistoria} - ${item.ApellidosNombres}` }}
                                    </template>
                                    <template v-slot:[`item.FechaRegistro`]="{ item }" >
                                        {{ item.FechaRegistro | moment('DD/MM/YYYY HH:mm') }}
                                    </template>
                                    <template v-slot:[`item.actions`]="{ item }" >
                                        <v-btn icon small @click="onSubmit(item)" title="Seleccionar"
                                            :loading="saving.includes(item.IdEstancia)"
                                            :disabled="saving.length > 0"
                                        >
                                            <v-icon>mdi-cursor-pointer</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-col>
                            <v-col cols="12">
                                <v-pagination class="mx-auto"
                                    v-model="page"
                                    :length="pageCount"
                                    total-visible="7"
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
    props: {
        tiposServicios: {
            type: Array,
            default: () => [],
        },
        servicios: {
            type: Array,
            default: () => [],
        },
    },

    data() {
        return {
            icon: 'mdi-account-injury',
            title: 'SELECCIONAR PACIENTE',
            dialog: false,
            saving: [],
            loading: false,
            form: new Form({
                IdTipoServicio: null,
                IdServicio: null,
                IdCuenta: null,
                Historia: null,
                CambiarCama: 0,

                ConOxigeno: null,
                ConVentilador: null,

                BuscarPor: 'Cuenta',
                BuscarTexto: null,
            }),

            opcionesBuscar: [
                { value: 'Cuenta', text: 'Cuenta' },
                { value: 'Historia', text: 'Historia' },
                { value: 'Apellidos', text: 'Apellidos' },
            ],

            items: [],
            page: 1,
            itemsPerPage: 10,
            pageCount: 0,


            meta: {},
            loadedMeta: false,
            loadingMeta: false,

            headers: [ 
                { text: 'Seleccionar', value: 'actions', width: '60', align: 'center' },
                { text: 'F. Registro', value: 'FechaRegistro', width: '150', align: 'center' },
                { text: 'N° Cuenta', value: 'IdCuenta', width: '100', align: 'center' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Cama', value: 'Cama', align: 'center' },
                { text: 'Con Oxígeno', value: 'ConOxigeno', width: '100', align: 'center' },
                { text: 'Con Ventilador', value: 'ConVentilador', width: '100', align: 'center' }
            ],

            cama: null,
        }
    },

    computed: {
        _servicios() {
            if(this.form.IdTipoServicio) {
                return this.servicios.filter(x => x.IdTipoServicio === this.form.IdTipoServicio)
            }else {
                return this.servicios
            }
        }
    },

    methods: {
        onSelect(item) {

        },

        async open(cama) {
            this.dialog = true
            this.cama = cama

            const servicio = this.servicios.find(x => x.IdServicio === cama.IdServicioActual)
            //const servicio = this.servicios.find(x => x.IdServicio === cama.IdServicioPropietario)
            if(servicio) {
                this.form.IdTipoServicio = servicio.IdTipoServicio
                this.form.IdServicio = servicio.IdServicio
            }

            this.getData();
        },

        close() {
            this.dialog = false
            this.cama = null
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                this.items = []
                this.pageCount = 0
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const { data } = await this.form.get('/common/camas/recibir/estancias', {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', 'Error al cargar las camas')
            } finally {
                this.loading = false
            }
        },
        updateOxigeno(item) {
            this.form.ConOxigeno = item.ConOxigeno;
        },
        updateVentilador(item) {
            this.form.ConVentilador = item.ConVentilador;
        },
        async onSubmit(estancia) {
            try {
                this.saving.push(estancia.IdEstancia)
                const params = {
                    IdEstancia: estancia.IdEstancia,
                    IdCama: this.cama.IdCama,
                    ConOxigeno: this.form.ConOxigeno,
                    ConVentilador: this.form.ConVentilador
                }
                const { data } = await axios.post('/common/camas/recibir/estancias', params)
                this.$emit('submited', data.data)
                this.close()
            } catch (error) {
                this.$toast('error', 'Error al recepcionar el paciente en la cama')
            } finally {
                this.saving = this.saving.filter(x => x !== estancia.IdEstancia)
            }
        },
    }
}
</script>

<style>

</style>
