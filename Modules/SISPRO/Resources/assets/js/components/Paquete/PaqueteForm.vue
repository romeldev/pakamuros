<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <!-- PaqueteAuto -->
                    <v-col cols="4" sm="2">
                        <v-switch dense outlined inset
                            class="mt-1 ml-1"
                            label="Auto"
                            v-model="form.PaqueteAuto"
                            hide-details="auto"
                            :error="form.errors.has('PaqueteAuto')"
                            :error-messages="form.errors.get('PaqueteAuto')"
                            :readonly="readonly"
                        ></v-switch>
                    </v-col>

                    <!-- IdPeriodo -->
                    <v-col cols="8" sm="4">
                        <v-select dense outlined
                            :items="meta.periodos"
                            item-value="IdPeriodo"
                            label="Periodo" :clearable="clearable"
                            :readonly="readonly"
                            v-model="form.IdPeriodo"
                            hide-details="auto"
                            :error="form.errors.has('IdPeriodo')"
                            :error-messages="form.errors.get('IdPeriodo')"
                            :loading="loadingMeta"
                            @change="changePeriodo"
                        >
                            <template v-slot:selection="{item}">
                                {{ `${item.Anio} - ${item.DescripcionMes}` }}
                                <v-chip class="ml-3"
                                    v-if="item.FechaApertura!=null"
                                    x-small
                                    :color="item.FechaCierre? 'error': 'success'"
                                >
                                    {{ item.FechaCierre? 'Cerrado': 'Abierto' }}
                                </v-chip>
                            </template>
                            <template v-slot:item="{item}">
                                <v-list-item-content>
                                    <v-list-item-title>
                                        {{ `${item.Anio} - ${item.DescripcionMes}` }}
                                    </v-list-item-title>
                                </v-list-item-content>
                                <v-list-item-action>
                                    <v-chip
                                        v-if="item.FechaApertura!=null"
                                        x-small
                                        :color="item.FechaCierre? 'error': 'success'"
                                    >
                                        {{ item.FechaCierre? 'Cerrado': 'Abierto' }}
                                    </v-chip>
                                </v-list-item-action>
                            </template>
                        </v-select>
                    </v-col>

                    <!-- Correlativo -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            label="Correlativo"
                            placeholder="00000" :clearable="clearable"
                        :readonly="readonly"
                            v-model="form.Correlativo"
                            hide-details="auto"
                            :error="form.errors.has('Correlativo')"
                            :error-messages="form.errors.get('Correlativo')"
                            suffix=".zip"
                            :prefix="_prefixNombre"
                        ></v-text-field>
                    </v-col>

                    <!-- Fuas array -->
                    <v-col cols="12" v-if="form.PaqueteAuto">
                        <v-row dense>
                            <!-- Filtro Desde -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined :clearable="clearable"
                        :readonly="readonly"
                                    type="datetime-local"
                                    label="Desde"
                                    v-model="filtro.FechaInicio"
                                    hide-details="auto"
                                    :error="filtro.errors.has('FechaInicio')"
                                    :error-messages="filtro.errors.get('FechaInicio')"
                                    @keyup.enter="getFuas()"
                                ></v-text-field>
                            </v-col>
                            <!-- Filtro Hasta -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined :clearable="clearable"
                        :readonly="readonly"
                                    type="datetime-local"
                                    label="Hasta"
                                    v-model="filtro.FechaFin"
                                    hide-details="auto"
                                    :error="filtro.errors.has('FechaFin')"
                                    :error-messages="filtro.errors.get('FechaFin')"
                                    @keyup.enter="getFuas()"

                                    append-outer-icon="mdi-magnify"
                                    @click:append-outer="getFuas()"
                                ></v-text-field>
                            </v-col>

                            <!-- Fuas -->
                            <v-col cols="12">
                                <v-card>
                                    <v-data-table dense
                                        :headers="fuaHeaders"
                                        :items="fuas"
                                        disable-sort
                                        disable-filtering
                                        disable-pagination
                                        hide-default-footer
                                        :loading="loadingFuas"
                                        item-key="IdFua"
                                        show-select
                                        v-model="form.Fuas"
                                        class="elevation-2 rounded"
                                    >
                                        <template v-slot:[`item.FechaAtencion`]="{ item }" >
                                            {{ item.FechaAtencion | moment('DD/MM/YYYY HH:mm') }}
                                        </template>

                                        <template v-slot:[`item.Estado`]="{ item }" >
                                            <v-chip x-small dark
                                                :color="`#${item.Estado.Color}`"
                                            >{{item.Estado.Descripcion}}</v-chip>
                                        </template>
                                        <template v-slot:[`item.actions`]="{ item }" >
                                            <v-btn small icon @click="$refs.FuaForm.open({ action: 'show', item })">
                                                <v-icon color="success">mdi-eye</v-icon>
                                            </v-btn>
                                        </template>
                                    </v-data-table>
                                </v-card>
                                <error-message class="ml-3 mt-1"
                                    :v-if="form.errors.has('Fuas')"
                                    :message="form.errors.get('Fuas')"
                                ></error-message>
                            </v-col>


                        </v-row>
                    </v-col>

                    <!-- FuasManuales -->
                    <v-col cols="12" v-else>
                        <v-textarea dense outlined
                            :clearable="clearable"
                        :readonly="readonly"
                            label="Fuas Manuales"
                            v-model="form.FuasManuales"
                            hide-details="auto"
                            :error="form.errors.has('FuasManuales')"
                            :error-messages="form.errors.get('FuasManuales')"
                        ></v-textarea>

                    </v-col>

                    <!-- Nota -->
                    <v-col cols="12">
                        <v-textarea dense outlined  rows="1"
                            label="Nota" :clearable="clearable"
                        :readonly="readonly"
                            v-model="form.Nota"
                            hide-details="auto"
                            :error="form.errors.has('Nota')"
                            :error-messages="form.errors.get('Nota')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <span v-if="form.PaqueteAuto">
                    Fuas Seleccionados: {{form.Fuas.length}}
                </span>
                <span v-else>
                    Fuas ingresados: {{  fuasManualesCounter }}
                </span>

                <v-spacer></v-spacer>
                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'delete'"
                    :disabled="loading"
                >Eliminar</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'edit'"
                    :disabled="loading"
                >Actualizar</v-btn>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'create'"
                    :disabled="loading"
                >Guardar</v-btn>
            </v-card-actions>
        </v-card>

        <FuaForm ref="FuaForm" />
    </v-dialog>
</template>

<script>
import FuaForm from './../Fua/FuaForm.vue'

import {mapState} from 'vuex'
export default {
    components: {
        FuaForm,
    },
    data() {
        return {
            tab: 0,
            icon: 'mdi-package',
            title: 'PAQUETE',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/sis/paquetes',

            loadingFuas: false,

            form: new Form({
                IdPaquete: null,
                IdPeriodo: null,
                Nombre: null,
                Fuas: [],
                Anio: null,
                Mes: null,
                Correlativo: null,

                FuasManuales: '',
                PaqueteAuto: true,
                Nota: null,
            }),

            filtro: new Form({
                FechaInicio: this.$moment().startOf('day').format('YYYY-MM-DD\THH:mm'),
                FechaFin: this.$moment().format('YYYY-MM-DD\THH:mm'),
            }),

            meta: {
                periodos: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            action: 'create',

            fuas: [],

            fuaHeaders: [
                { text: 'FUA', value: 'Numero', align: 'center'  },
                { text: 'Fecha Atención', value: 'FechaAtencion', align: 'center'  },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Servicio', value: 'Servicio', align: 'center'  },
                { text: 'Periodo', value: 'Periodo', align: 'center'  },
                { text: 'Estado', value: 'Estado', align: 'center'  },
                { text: 'Acciones', value: 'actions', align: 'center'  },
            ],
        }
    },

    computed: {
        anios() {
            return [ '2023', '2022' ]
        },
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },

        meses() {
            return [
                { value: '01', text: 'Enero' },
                { value: '02', text: 'Febrero' },
                { value: '03', text: 'Marzo' },
                { value: '04', text: 'Abril' },
                { value: '05', text: 'Mayo' },
                { value: '06', text: 'Junio' },
                { value: '07', text: 'Julio' },
                { value: '08', text: 'Agosto' },
                { value: '09', text: 'Setiembre' },
                { value: '10', text: 'Octubre' },
                { value: '11', text: 'Noviembre' },
                { value: '12', text: 'Diciembre' },
            ]
        },

        ...mapState({
            CodigoEstablecimiento: state => state.system.config.CodigoEstablecimiento,
        }),

        _prefixNombre() {
            if(this.CodigoEstablecimiento && this.form.Anio && this.form.Mes){

                //completar con ceros a la izquierda a "CodigoEstablecimiento" hasta tener 8 digitos
                const codigoEstablecimiento = this.CodigoEstablecimiento.padStart(8, '0')


                return `${codigoEstablecimiento}-${this.form.Anio}-${this.form.Mes}`
            }
        },

        fuasManualesCounter() {
            let lines = this.form.FuasManuales.split('\n')
            return lines.filter(l => l.trim().length).length
        },
    },

    methods: {
        changePeriodo() {
            const periodo = this.meta.periodos.find(p => p.IdPeriodo == this.form.IdPeriodo)

            if(periodo!=-1){
                this.form.Anio = periodo.Anio
                this.form.Mes = periodo.Mes
            }
        },

        async open({action, item}){
            this.filtro.clear()
            this.filtro.reset()

            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action=action

            if(!this.loadedMeta) this.getMeta()

            if(action!='create'){
                this.form.fill(item)
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.item = null
            this.index = null
            this.dialog = false
            this.fuas = []
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaPaqueteForm',
                }
                const {data} = await axios.get(`/sis/common`, {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingMeta = false
            }
        },

        async getFuas() {
            // if( !(this.form.Anio && this.form.Mes)) return false
            try {
                this.loadingFuas = true
                const params = {
                    FechaInicio: this.filtro.FechaInicio,
                    FechaFin: this.filtro.FechaFin,
                }
                const {data} = await this.filtro.get(`/sis/fuas/listado/pendientes-envio`, {params})
                this.fuas = data.data
            } catch (error) {
                if(error.response?.status !== 422){
                    console.error(error.message)
                    this.$toast('error', 'Error al consultar fuas pendientes de envio')
                }
            } finally {
                this.loadingFuas = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                // const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdFuaAtencion}`
                const url = method=='POST'? `${this.apiResourceV2}`: `${this.apiResourceV2}/${this.form.IdFuaAtencion}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Paquete generado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Paquete actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Paquete eliminado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }
                this.close()
            } catch (error) {

                if(this.form.errors.has('NoTieneConsumos'))  this.$toast('error', 'No tiene consumos registrados (Medicamentos, Insumos, Procedimientos)');

                if(error.response && error.response.status == 422){
                    if(this.form.errors.has('autogenerado'))  this.$toast('error', this.form.errors.get('autogenerado'))
                }else {
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },
    }
}
</script>
