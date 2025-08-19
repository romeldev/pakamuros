<template>
    <v-dialog
        v-model="dialog"
        scrollable width="1260"
        persistent
        :fullscreen="$vuetify.breakpoint.mdAndDown"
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
                    <template>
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
                                    disabled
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
                                    disabled
                                ></v-autocomplete>
                            </v-col>
                            <!-- BuscarPor -->
                            <v-col cols="5" sm="6" md="3">
                                <v-select dense outlined
                                    :items="opcionesBuscar"
                                    label="Buscar por"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    v-if="!form.IdAtencion"
                                ></v-select>
                            </v-col>
                            <!-- BuscarTexto -->
                            <v-col cols="7" sm="6" md="3">
                                <v-text-field clearable dense outlined
                                    label="Buscar texto"
                                    v-model="form.BuscarTexto"
                                    hide-details="auto"
                                    v-if="!form.IdAtencion"
                                ></v-text-field>
                            </v-col>
                            <!-- CambiarCama -->
                            <v-col cols="auto" v-if="this.form.CambiarCama == 0 && !loading">
                                <v-switch clearable dense outlined
                                    inset
                                    true-value="1"
                                    false-value="0"
                                    label="Cambiar cama"
                                    v-model="form.CambiarCama"
                                    hide-details="auto"
                                    class="mt-1 mr-2"
                                    @change="getData()"
                                ></v-switch>
                            </v-col>

                            <!-- Actions -->
                            <v-col cols="auto" v-if="!form.IdAtencion">
                                <v-btn @click="getData()" fab small hide-details="auto" dark class="primary" title="BUSCAR"><v-icon>mdi-magnify</v-icon></v-btn>
                            </v-col>
                    </template>
                    <template>

                    </template>

                            <!-- Atenciones -->
                            <v-col cols="12" sm="12">
                                <v-data-table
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
                                        <div class="d-flex align-center justify-center">
                                            <v-radio-group row dense
                                                v-model="item.ConOxigeno" 
                                                hide-details 
                                                class="mt-0 pt-0 pr-0 mr-n2"
                                                :error="form.errors.has('ConOxigeno')"
                                                :error-messages="form.errors.get('ConOxigeno')"
                                                @change="updateOxigeno(item)"
                                            >
                                                <v-radio class="custom-checkbox"
                                                    :value="true" label="Sí" color="primary"
                                                ></v-radio>
                                                <v-radio class="custom-checkbox"
                                                    :value="false" label="No" color="primary"
                                                ></v-radio>
                                            </v-radio-group>
                                            <div style="width: 120px;" v-if="item.ConOxigeno == true">
                                                <v-select
                                                    v-model="item.IdCamasConOxigeno"
                                                    :items="conOxi"
                                                    item-text="siglas"
                                                    item-value="value"
                                                    dense outlined hide-details
                                                    class="mt-1" label="Tipo"
                                                    :error="form.errors.has('IdCamasConOxigeno')"
                                                    :error-messages="form.errors.get('IdCamasConOxigeno')"
                                                    @change="updateOxigeno(item)"
                                                >
                                                    <template v-slot:item="{ item }">
                                                        <v-tooltip bottom>
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <span v-bind="attrs" v-on="on">{{ item.siglas }}</span>
                                                            </template>
                                                            <span>{{ item.text }}</span>
                                                        </v-tooltip>
                                                    </template>
                                                    <template v-slot:selection="{ item }">
                                                        <v-tooltip bottom>
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <span v-bind="attrs" v-on="on">{{ item.siglas }}</span>
                                                            </template>
                                                            <span>{{ item.text }}</span>
                                                        </v-tooltip>
                                                    </template>
                                                </v-select>
                                            </div>
                                        </div>
                                    </template>

                                    <template v-slot:[`item.ConVentilador`]="{ item }">
                                        <div class="d-flex align-center justify-center">
                                            <v-radio-group 
                                                v-model="item.ConVentilador" 
                                                hide-details row dense
                                                class="mt-0 pt-0 pr-0 mr-n2"
                                                :error="form.errors.has('ConVentilador')"
                                                :error-messages="form.errors.get('ConVentilador')"
                                                @change="updateVentilador(item)"
                                            >
                                                <v-radio :value="true" color="primary"
                                                    label="Sí" class="custom-checkbox"
                                                ></v-radio>
                                                <v-radio :value="false" color="primary"
                                                    label="No" class="custom-checkbox"
                                                ></v-radio>
                                            </v-radio-group>
                                            <div style="width: 120px;" v-if="item.ConVentilador == true">
                                                <v-select
                                                    v-model="item.IdCamasConVentilador"
                                                    :items="conVenti"
                                                    item-text="siglas"
                                                    item-value="value"
                                                    dense outlined hide-details
                                                    class="mt-1" label="Tipo"
                                                    :error="form.errors.has('IdCamasConVentilador')"
                                                    :error-messages="form.errors.get('IdCamasConVentilador')"
                                                    @change="updateVentilador(item)"
                                                >
                                                    <template v-slot:item="{ item }">
                                                        <v-tooltip bottom>
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <span v-bind="attrs" v-on="on">{{ item.siglas }}</span>
                                                            </template>
                                                            <span>{{ item.text }}</span>
                                                        </v-tooltip>
                                                    </template>
                                                    <template v-slot:selection="{ item }">
                                                        <v-tooltip bottom>
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <span v-bind="attrs" v-on="on">{{ item.siglas }}</span>
                                                            </template>
                                                            <span>{{ item.text }}</span>
                                                        </v-tooltip>
                                                    </template>
                                                </v-select>
                                            </div>
                                        </div>
                                    </template>
                                    <template v-slot:[`item.EquipoMulti`]="{ item }">
                                        <div class="d-flex align-center justify-center">
                                            <v-radio-group row dense
                                                v-model="item.EquipoMulti" 
                                                hide-details 
                                                class="mt-0 pt-0"
                                                :error="form.errors.has('EquipoMulti')"
                                                :error-messages="form.errors.get('EquipoMulti')"
                                                @change="updateEquipoMulti(item)"
                                            >
                                                <v-radio class="custom-checkbox"
                                                    :value="true" label="Sí" color="primary"
                                                ></v-radio>
                                                <v-radio class="custom-checkbox"
                                                    :value="false" label="No" color="primary"
                                                ></v-radio>
                                            </v-radio-group>
                                        </div>
                                    </template>
                                    <template v-slot:[`item.MonitorFetal`]="{ item }">
                                        <div class="d-flex align-center justify-center">
                                            <v-radio-group row dense
                                                v-model="item.MonitorFetal" 
                                                hide-details 
                                                class="mt-0 pt-0"
                                                :error="form.errors.has('MonitorFetal')"
                                                :error-messages="form.errors.get('MonitorFetal')"
                                                @change="updateMonitorFetal(item)"
                                            >
                                                <v-radio class="custom-checkbox"
                                                    :value="true" label="Sí" color="primary"
                                                ></v-radio>
                                                <v-radio class="custom-checkbox"
                                                    :value="false" label="No" color="primary"
                                                ></v-radio>
                                            </v-radio-group>
                                        </div>
                                    </template>
                                    <template v-slot:[`item.BombaInfusion`]="{ item }">
                                        <div class="d-flex align-center justify-center">
                                            <v-radio-group row dense
                                                v-model="item.BombaInfusion" 
                                                hide-details 
                                                class="mt-0 pt-0"
                                                :error="form.errors.has('BombaInfusion')"
                                                :error-messages="form.errors.get('BombaInfusion')"
                                                @change="updateBombaInfusion(item)"
                                            >
                                                <v-radio class="custom-checkbox"
                                                    :value="true" label="Sí" color="primary"
                                                ></v-radio>
                                                <v-radio class="custom-checkbox"
                                                    :value="false" label="No" color="primary"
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
        conOxi: {
            type: Array,
            default: () => [],
        },
        conVenti: {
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
                IdAtencion: null, // <-- agregar aquí

                ConOxigeno: null,
                ConVentilador: null,
                EquipoMulti: null,
                MonitorFetal: null,
                BombaInfusion: null,
                IdCamasConOxigeno: null,
                IdCamasConVentilador: null,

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
                { text: 'F. Registro', value: 'FechaRegistro', width: '100', align: 'center' },
                { text: 'N° Cuenta', value: 'IdCuenta', width: '80', align: 'center' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Cama', value: 'Cama', align: 'center', width: '60' },
                { text: 'Con Oxígeno', value: 'ConOxigeno', width: '100', align: 'center' },
                { text: 'Con Ventilador', value: 'ConVentilador', width: '100', align: 'center' },
                { text: 'Equipo Multiparámetro', value: 'EquipoMulti', width: '100', align: 'center' },
                { text: 'Monitor Fetal Elec', value: 'MonitorFetal', width: '100', align: 'center' },
                { text: 'Bomba Infusión', value: 'BombaInfusion', width: '100', align: 'center' },
                { text: 'Asignar', value: 'actions', width: '60', align: 'center' },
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
            this.cama = cama || null

            if (this.cama) {
                const servicio = this.servicios.find(x => x.IdServicio === this.cama.IdServicioActual)
                if (servicio) {
                    this.form.IdTipoServicio = servicio.IdTipoServicio
                    this.form.IdServicio = servicio.IdServicio
                }

                // Si la cama viene con paciente/atención, usamos IdAtencion para filtrar
                if (this.cama.IdAtencion) {
                    this.form.IdAtencion = this.cama.IdAtencion
                    
                    // Forzamos CambiarCama = 1 cuando abrimos desde una cama ocupada
                    this.form.CambiarCama = 1
                } else {
                    // Si la cama no tiene IdAtencion pero tiene paciente, podríamos usar IdPaciente
                    this.form.IdAtencion = null
                }
            } else {
                this.form.IdAtencion = null
            }

            this.getData()
        },


        close() {
            this.form.clear()
            this.form.reset()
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
            // Actualizar los valores en el formulario
            this.form.ConOxigeno = item.ConOxigeno;
            
            // Resetear IdCamasConOxigeno si ConOxigeno es false
            if (item.ConOxigeno == false) {
                item.IdCamasConOxigeno = null;
                this.form.IdCamasConOxigeno = null;
            } else {
                this.form.IdCamasConOxigeno = item.IdCamasConOxigeno;
            }
            
            // Forzar actualización de la UI si es necesario
            this.$forceUpdate();
        },
        updateVentilador(item) {
            // Actualizar los valores en el formulario
            this.form.ConVentilador = item.ConVentilador;
            
            // Resetear IdCamasConVentilador si ConVentilador es false
            if (item.ConVentilador == false) {
                item.IdCamasConVentilador = null;
                this.form.IdCamasConVentilador = null;
            } else {
                this.form.IdCamasConVentilador = item.IdCamasConVentilador;
            }
            
            // Forzar actualización de la UI si es necesario
            this.$forceUpdate();
        },
        updateEquipoMulti(item) {
            this.form.EquipoMulti = item.EquipoMulti;
        },
        updateMonitorFetal(item) {
            this.form.MonitorFetal = item.MonitorFetal;
        },
        updateBombaInfusion(item) {
            this.form.BombaInfusion = item.BombaInfusion;
        },
        async onSubmit(item) {
            try {
                this.saving.push(item.IdEstancia)
                const params = {
                    IdEstancia: item.IdEstancia,
                    IdCama: this.cama.IdCama,
                    ConOxigeno: item.ConOxigeno,
                    ConVentilador: item.ConVentilador,
                    EquipoMulti: item.EquipoMulti,
                    MonitorFetal: item.MonitorFetal,
                    BombaInfusion: item.BombaInfusion,
                    IdCamasConOxigeno: item.ConOxigeno ? item.IdCamasConOxigeno : null,
                    IdCamasConVentilador: item.ConVentilador ? item.IdCamasConVentilador : null,
                }
                const { data } = await axios.post('/common/camas/recibir/estancias', params)
                this.$emit('submited', data.data)
                this.close()
            } catch (error) {
                this.form.errors.set(error.response.data.errors);
                this.$toast('error', 'Error al recepcionar el paciente en la cama')
            } finally {
                this.saving = this.saving.filter(x => x !== item.IdEstancia)
            }
        },
    }
}
</script>

<style scoped>
  .custom-checkbox >>> .v-label {
      margin-bottom: 0 !important;
  }
</style>
