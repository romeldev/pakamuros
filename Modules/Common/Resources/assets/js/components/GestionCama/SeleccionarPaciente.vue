<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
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
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>
                    <!-- Filtro -->
                    <v-col cols="12" sm="12">
                        <v-row>
                            <!-- IdTipoServicio -->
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
                            <v-col cols="12" sm="6" md="3">
                                <v-select dense outlined
                                    :items="opcionesBuscar"
                                    label="Buscar por"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                ></v-select>
                            </v-col>
                            <!-- BuscarTexto -->
                            <v-col cols="12" sm="6" md="3">
                                <v-text-field clearable dense outlined
                                    label="Buscar texto"
                                    v-model="form.BuscarTexto"
                                    hide-details="auto"
                                ></v-text-field>
                            </v-col>
                            <!-- CambiarCama -->
                            <v-col cols="12" sm="6" md="3">
                                <v-switch clearable dense outlined
                                    inset
                                    true-value="1"
                                    false-value="0"
                                    label="Cambiar cama"
                                    v-model="form.CambiarCama"
                                    hide-details="auto"
                                    class="mt-0"
                                    @change="getData()"
                                ></v-switch>
                            </v-col>

                            <!-- Actions -->
                            <v-col cols="12" sm="6" md="3">
                                <v-btn @click="getData()" text class="info" block>BUSCAR</v-btn>
                            </v-col>
                        </v-row>
                    </v-col>

                    <!-- Atenciones -->
                    <v-col cols="12" sm="12">
                        <v-card outlined>
                            <v-card-text class="pa-0">
                                <v-data-table dense
                                    :headers="headers"
                                    :items="items"
                                    :loading="loading"
                                    disable-filtering
                                    disable-pagination
                                    disable-sort
                                    hide-default-footer
                                >
                                    <template v-slot:[`item.ApellidosNombres`]="{ item }" >
                                        {{ `${item.NumeroHistoria} - ${item.ApellidosNombres}` }}
                                    </template>
                                    <template v-slot:[`item.FechaRegistro`]="{ item }" >
                                        {{ item.FechaRegistro | moment('DD/MM/YYYY HH:mm') }}
                                    </template>
                                    <template v-slot:[`item.actions`]="{ item }" >
                                        <v-btn icon small @click="onSubmit(item)" color="info"
                                            :loading="saving.includes(item.IdEstancia)"
                                            :disabled="saving.length > 0"
                                        >
                                            <v-icon>mdi-cursor-pointer</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-card-text>
                            <v-card-actions>
                                <v-pagination class="mx-auto"
                                    v-model="page"
                                    :length="pageCount"
                                    total-visible="7"
                                    @input="getData(false)"
                                ></v-pagination>
                            </v-card-actions>
                        </v-card>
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
                { text: 'F.REGISTRO', value: 'FechaRegistro', width: '150', align: 'center' },
                { text: 'CUENTA', value: 'IdCuenta', width: '80', align: 'center' },
                { text: 'PACIENTE', value: 'ApellidosNombres' },
                { text: 'CAMA', value: 'Cama' },
                { text: '', value: 'actions', width: '60' },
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

            const servicio = this.servicios.find(x => x.IdServicio === cama.IdServicioPropietario)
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

        async onSubmit(estancia) {
            try {
                this.saving.push(estancia.IdEstancia)
                const params = {
                    IdEstancia: estancia.IdEstancia,
                    IdCama: this.cama.IdCama,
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
