<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="650" :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card >
            <v-card-title style="background: #339DBF;" class="mb-1">
                <!-- <v-icon v-if="icon" left>{{ icon }}</v-icon> -->

                <span class="white--text">{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon class="white--text">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text class="pt-3">
                <v-row>
                    <!-- TipoConsulta -->
                    <v-col cols="12" sm="8" md="8">
                        <v-select dense outlined
                            :items="meta.tiposConsulta"
                            label="Tipo Consulta"
                            v-model="form.TipoConsulta"
                            hide-details="auto"
                            :error="form.errors.has('TipoConsulta')"
                            :error-messages="form.errors.get('TipoConsulta')"
                        ></v-select>
                    </v-col>
                    <!-- CodigoEstab -->
                    <v-col cols="6" sm="4" md="4">
                        <v-text-field dense outlined
                            :items="meta.CodigoEstab"
                            label="Codigo EESS" clearable
                            v-model="form.CodigoEstab"
                            hide-details="auto"
                            :error="form.errors.has('CodigoEstab')"
                            :error-messages="form.errors.get('CodigoEstab')"
                        ></v-text-field>
                    </v-col>
                    <!-- IdTipoDocumento -->
                    <v-col cols="6" sm="6" md="6">
                        <v-select dense outlined
                            :items="meta.tiposDocumento"
                            label="Tipo Documento"
                            v-model="form.IdTipoDocumento"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoDocumento')"
                            :error-messages="form.errors.get('IdTipoDocumento')"
                        ></v-select>
                    </v-col>
                    <!-- NumeroDocumento -->
                    <v-col cols="12" sm="6" md="6">
                        <v-text-field dense outlined
                            :items="meta.tiposConsulta"
                            label="N° Documento" clearable
                            v-model="form.NumeroDocumento"
                            hide-details="auto"
                            :error="form.errors.has('NumeroDocumento')"
                            :error-messages="form.errors.get('NumeroDocumento')"
                            autofocus
                            @keyup.enter="getData()"
                            :readonly="blockNumeroDocumento"
                        ></v-text-field>
                    </v-col>
                    <!-- CodigoEstab -->
                    <v-col cols="12" class="text-right py-0">
                        <v-btn color="#339DBF" dark @click="getData()" :loading="loading" small>
                            <v-icon left>mdi-magnify</v-icon>
                            Buscar
                        </v-btn>
                    </v-col>
                    <v-col cols="12">
                        <v-card outlined v-for="(referencia, key) in referencias" :key="key" class="mt-2">
                            <v-card-subtitle class="d-flex py-2">
                                <v-icon left small>mdi-pound-box</v-icon>
                                <span class="font-weight-bold">{{ referencia.NumeroReferencia }}</span>
                                <v-chip x-small class="ml-3 mt-1" :color="referencia.Estado?.Color || ''" dark>
                                    {{ referencia.Estado?.Descripcion || referencia.DescEstado }}
                                </v-chip>
                                <v-spacer></v-spacer>

                                <span>
                                    <v-icon small>mdi-calendar</v-icon>
                                    <span>{{ $moment(referencia.FechaEnvio).format('DD/MM/YYYY') }}</span>
                                </span>
                            </v-card-subtitle>
                            <v-card-text>
                                <div><b>Establecimiento Origen:</b> {{ `${referencia.IpressOrigen.Nombre} (${referencia.IpressOrigen.Codigo})` }}</div>
                                <div><b>Servicio Origen:</b> {{ `${referencia.UpssOrigen.Descripcion} (${referencia.UpssOrigen.Codigo})` }}</div>
                                <div><b>Servicio Destino:</b> {{ `${referencia.UpssDestino.Descripcion} (${referencia.UpssDestino.Codigo})` }}</div>
                                <div v-if="referencia.Especialidad">
                                    <b>Especialidad:</b> {{ `${referencia.Especialidad.Descripcion} (${referencia.Especialidad.Codigo})` }}
                                </div>
                                <div class="d-flex">
                                    <b>Documento:</b> {{ `${referencia.Documento.Descripcion} - ${referencia.NumeroDocumento}` }}
                                    <v-spacer></v-spacer>

                                    <v-btn x-small class="success" @click="onSelect(referencia)" v-if="canSelect"
                                        :disabled="!canSelectEstado(referencia)"
                                    >
                                        <v-icon left>mdi-check</v-icon>
                                        Seleccionar
                                    </v-btn>
                                </div>
                            </v-card-text>
                            
                        </v-card>
                        
                    </v-col>
                    <!-- PAGINACIÓN -->
                    <template  v-if="paginate.total > 0">
                        <v-col cols="12" sm="3" md="3">
                            <v-select dense outlined
                                v-model="paginate.porPagina"
                                :items="[3, 10, 25, 50, 100]"
                                label="Por página"
                                hide-details="auto"
                                @change="getData()"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="9" md="9">
                            <v-pagination
                                v-model="page"
                                :length="paginate.paginas"
                                total-visible="7"
                                @input="getData()"
                            ></v-pagination>
                        </v-col>
                    </template>
                    
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        canSelect: {
            type: Boolean,
            default: false
        },

        closeOnSelect: {
            type: Boolean,
            default: true
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'CONSULTA REFERENCIA',
            apiResource: '/refcon/consulta-referencia',
            apiCommon: '/refcon/common?service=getMetaConsultaReferenciaForm',
            loading: false,
            dialog: false,
            form: new Form({
                TipoConsulta: 'consultaReferenciaPaciente',
                IdTipoDocumento: 1,
                NumeroDocumento: null,
                CodigoEstab: null,      //demo
            }),

            meta: {
                tiposConsulta: [],
                tiposDocumento: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            referencias: [],

            blockNumeroDocumento: false,

            page: 1,
            paginate: {
                paginas: 0,
                porPagina: 10,
                total: 0,
            }
            
        }
    },


    methods: {
        canSelectEstado(item) {
            const estado = item.Estado?.Descripcion || null

            return ['RECIBIDO', 'CITADO', 'ACEPTADO'].includes(estado)
        },

        onSelect(referencia) {
            this.$emit('click:select', referencia)

            if(this.closeOnSelect) this.close()
        },

        fechaReferencia(fecha) {
            // crear fecha con formado YYYYMMDD
            const data = this.$moment(fecha, 'YYYYMMDD')
            return data.format('DD/MM/YYYY')
        },

        async open(payload=null) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.referencias = []
            this.paginate.total = 0
            if(!this.loadedMeta) await this.getMeta()

            // por defecto el condigo del establecimiento
            this.form.CodigoEstab = this.$store.state.system.config.CodigoEstablecimiento

            //developer
            // this.form.NumeroDocumento = '03227868'
            // this.form.CodigoEstab = '4210'

            if(payload) {
                this.form.TipoConsulta = payload.TipoConsulta || this.form.TipoConsulta
                this.form.IdTipoDocumento = payload.IdTipoDocumento || this.form.IdTipoDocumento
                this.form.NumeroDocumento = payload.NumeroDocumento || this.form.NumeroDocumento
                this.form.CodigoEstab = payload.CodigoEstab || this.form.CodigoEstab


                if(this.form.TipoConsulta && this.form.IdTipoDocumento && this.form.NumeroDocumento && this.form.CodigoEstab) {
                    this.getData()
                }

                this.blockNumeroDocumento = payload.blockNumeroDocumento || false
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.blockNumeroDocumento = false
            this.referencias = []
        },

        async getData() {
            try {
                this.loading = true
                //this.referencias = []
                const params = {
                    ...this.form.data(),
                    pagina: this.page,
                    limite: this.paginate.porPagina,

                }
                const {data} = await this.form.get(this.apiResource, {params})

                if(data.success){
                    this.$toast('success', data.message ?? 'Consulta exitosa')
                    this.referencias = data.data
                    this.paginate = data?.paginate
                }else {
                    this.referencias = []
                    this.paginate.total = 0
                    this.$toast('warning', data.message)
                }
            } catch (error) {
                this.referencias = []
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const {data} = await this.form.get(this.apiCommon)
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

    }
}
</script>

<style>

</style>
