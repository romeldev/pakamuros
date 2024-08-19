<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined :loading="loading">
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text>
                <v-row class="mt-3">
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- IdTipoServicio -->
                            <v-col cols="12">
                                <v-select dense outlined
                                    :items="meta.tiposServicio"
                                    label="Tipo de servicio"
                                    v-model="form.IdTipoServicio"
                                    hide-details="auto"
                                    :error="form.errors.has('IdTipoServicio')"
                                    :error-messages="form.errors.get('IdTipoServicio')"
                                ></v-select>
                            </v-col>
                            <!-- IdDepartamento -->
                            <v-col cols="12">
                                <v-select dense outlined
                                    :items="meta.departamentos"
                                    label="Departamentos"
                                    v-model="form.IdDepartamento"
                                    hide-details="auto"
                                    :error="form.errors.has('IdDepartamento')"
                                    :error-messages="form.errors.get('IdDepartamento')"
                                ></v-select>
                            </v-col>
                            <!-- IdServicio -->
                            <v-col cols="12">
                                <v-select dense outlined
                                    :items="meta.servicios"
                                    label="Servicio"
                                    v-model="form.IdServicio"
                                    hide-details="auto"
                                    :error="form.errors.has('IdServicio')"
                                    :error-messages="form.errors.get('IdServicio')"
                                ></v-select>
                            </v-col>
                            <!-- Codigo -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Codigo"
                                    v-model="form.Codigo"
                                    hide-details="auto"
                                    :error="form.errors.has('Codigo')"
                                    :error-messages="form.errors.get('Codigo')"
                                ></v-text-field>
                            </v-col>
                            <!-- Nombre -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Nombre"
                                    v-model="form.Nombre"
                                    hide-details="auto"
                                    :error="form.errors.has('Nombre')"
                                    :error-messages="form.errors.get('Nombre')"
                                ></v-text-field>
                            </v-col>

                            <v-col cols="12" class="py-1">
                                <v-autocomplete dense outlined
                                    :items="meta.ups"
                                    label="Ups para SuSalud"
                                    v-model="form.CodigoServicioSuSalud"
                                    hide-details="auto"
                                    :error="form.errors.has('CodigoServicioSuSalud')"
                                    :error-messages="form.errors.get('CodigoServicioSuSalud')"
                                ></v-autocomplete>
                            </v-col>

                            <div class="seccion-title">SIS</div>
                            <!-- UsaFua -->
                            <v-col cols="12" class="py-1">
                                <v-checkbox dense outlined
                                    label="Se usa formato FUA"
                                    v-model="form.UsaFua"
                                    hide-details="auto"
                                    :error="form.errors.has('UsaFua')"
                                    :error-messages="form.errors.get('UsaFua')"
                                ></v-checkbox>
                            </v-col>

                            <div class="seccion-title">HOSPITALIACIÓN/EMERGENCIA</div>
                            <!-- CodigoServicioSem -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    label="Codigo (SEM)"
                                    v-model="form.CodigoServicioSem"
                                    hide-details="auto"
                                    :error="form.errors.has('CodigoServicioSem')"
                                    :error-messages="form.errors.get('CodigoServicioSem')"
                                ></v-text-field>
                            </v-col>
                            <!-- UbicacionSem -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    label="Ubicacion (SEM)"
                                    v-model="form.UbicacionSem"
                                    hide-details="auto"
                                    :error="form.errors.has('UbicacionSem')"
                                    :error-messages="form.errors.get('UbicacionSem')"
                                ></v-text-field>
                            </v-col>
                            <!-- EsObservacionEmergencia -->
                            <v-col cols="12" class="py-1" >
                                <v-checkbox dense outlined
                                    label="Es observacion de emergencia"
                                    v-model="form.EsObservacionEmergencia"
                                    hide-details="auto"
                                    :error="form.errors.has('EsObservacionEmergencia')"
                                    :error-messages="form.errors.get('EsObservacionEmergencia')"
                                ></v-checkbox>
                            </v-col>
                            <!-- EsObservacionEmergencia -->
                            <v-col cols="12" class="py-1">
                                <v-checkbox dense outlined
                                    label="Emite FUA desde Admisión Emergencia"
                                    v-model="form.EsObservacionEmergencia"
                                    hide-details="auto"
                                    :error="form.errors.has('EsObservacionEmergencia')"
                                    :error-messages="form.errors.get('EsObservacionEmergencia')"
                                ></v-checkbox>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-row>
                            <div class="seccion-title">SEXO Y EDAD</div>
                            <!-- IdTipoSexo -->
                            <v-col cols="12" sm="6">
                                <v-select dense outlined clearable
                                    :items="_tiposSexo"
                                    label="Tipo de sexo"
                                    v-model="form.SoloTipoSexo"
                                    hide-details="auto"
                                    :error="form.errors.has('SoloTipoSexo')"
                                    :error-messages="form.errors.get('SoloTipoSexo')"
                                ></v-select>
                            </v-col>
                            <!-- TipoEdad -->
                            <v-col cols="12" sm="6">
                                <v-select dense outlined
                                    :items="meta.tiposEdad"
                                    label="Tipo de edad"
                                    v-model="form.TipoEdad"
                                    hide-details="auto"
                                    :error="form.errors.has('TipoEdad')"
                                    :error-messages="form.errors.get('TipoEdad')"
                                ></v-select>
                            </v-col>

                            <!-- MinimaEdad -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    label="Edad (min)"
                                    v-model="form.MinimaEdad"
                                    hide-details="auto"
                                    :error="form.errors.has('MinimaEdad')"
                                    :error-messages="form.errors.get('MinimaEdad')"
                                ></v-text-field>
                            </v-col>
                            <!-- MaximaEdad -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    label="Edad (max)"
                                    v-model="form.MaximaEdad"
                                    hide-details="auto"
                                    :error="form.errors.has('MaximaEdad')"
                                    :error-messages="form.errors.get('MaximaEdad')"
                                ></v-text-field>
                            </v-col>

                            <div class="seccion-title">CONSULTA EXTERNA</div>

                            <!-- EsObservacionEmergencia -->
                            <v-col cols="12" class="py-1">
                                <v-checkbox dense outlined
                                    label="El consultorio no cobra por atencion a particulares"
                                    v-model="form.EsObservacionEmergencia"
                                    hide-details="auto"
                                    :error="form.errors.has('EsObservacionEmergencia')"
                                    :error-messages="form.errors.get('EsObservacionEmergencia')"
                                ></v-checkbox>
                            </v-col>
                            <!-- Triaje -->
                            <v-col cols="12" class="py-1">
                                <v-checkbox dense outlined
                                    label="El consultorio necesita triaje antes de la atención"
                                    v-model="form.Triaje"
                                    hide-details="auto"
                                    :error="form.errors.has('Triaje')"
                                    :error-messages="form.errors.get('Triaje')"
                                ></v-checkbox>
                            </v-col>
                            <!-- EsObservacionEmergencia -->
                            <v-col cols="12" class="py-1">
                                <v-checkbox dense outlined
                                    label="Se emite FUA desde citas"
                                    v-model="form.EsObservacionEmergencia"
                                    hide-details="auto"
                                    :error="form.errors.has('EsObservacionEmergencia')"
                                    :error-messages="form.errors.get('EsObservacionEmergencia')"
                                ></v-checkbox>
                            </v-col>
                            <!-- UsaModuloNinoSano -->
                            <v-col cols="12" class="py-1">
                                <v-checkbox dense outlined
                                    label="El consultorio una el modulo de niño sano"
                                    v-model="form.UsaModuloNinoSano"
                                    hide-details="auto"
                                    :error="form.errors.has('UsaModuloNinoSano')"
                                    :error-messages="form.errors.get('UsaModuloNinoSano')"
                                ></v-checkbox>
                            </v-col>
                            <!-- UsaModuloMaterno -->
                            <v-col cols="12" class="py-1">
                                <v-checkbox dense outlined
                                    label="El consultorio usa el modulo materno"
                                    v-model="form.UsaModuloMaterno"
                                    hide-details="auto"
                                    :error="form.errors.has('UsaModuloMaterno')"
                                    :error-messages="form.errors.get('UsaModuloMaterno')"
                                ></v-checkbox>
                            </v-col>
                            <!-- GeneraFuaEnBuzon -->
                            <v-col cols="12" class="py-1">
                                <v-checkbox dense outlined
                                    label="Fua se genera en el buzon"
                                    v-model="form.GeneraFuaEnBuzon"
                                    hide-details="auto"
                                    :error="form.errors.has('GeneraFuaEnBuzon')"
                                    :error-messages="form.errors.get('GeneraFuaEnBuzon')"
                                ></v-checkbox>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Remover
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-loupe',
            title: 'CONSULTORIO',
            apiResource: '/general/diagnosticos',
            dialog: false,
            saving: false,

            form: new Form({
                IdConsultorio: null,
                Nombre: null,
                IdServicio: null,
                IdTipoServicio: null,
                Codigo: null,
                IdProducto: null,
                SoloTipoSexo: null,
                MaximaEdad: null,
                CodigoServicioSem: null,
                UbicacionSem: null,
                CodigoServicioHIS: null,
                CostoCeroCe: null,
                MinimaEdad: null,
                IdEstado: null,
                Triaje: null,
                EsObservacionEmergencia: null,
                UsaModuloNinoSano: null,
                UsaModuloMaterno: null,
                UsaGalenHos: null,
                TipoEdad: null,
                UsaFUA: null,
                CodigoServicioSuSalud: null,
                CodigoServicioFua: null,
                FuaTipoAnexo2015: null,
                CodigoServicioRenaes: null,
                EsTriaje: null,
                EsTopico: null,
                TipoEmergencia: null,
                TiempoPromedioAtencion: null,
                GeneraFuaMasivo: false,
            }),

            action: null,

            meta: {
                tiposServicio: [],
                departamentos: [],
                servicios: [],
                tiposSexo: [],
                tiposEdad: [],
                ups: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            loading: false,
        }
    },

    computed: {
        _grupos() {
            return this.meta.grupos.filter(item => item.IdCapitulo==this.form.IdCapitulo)
        },

        _categorias() {
            return this.meta.categorias.filter(item => item.IdGrupo==this.form.IdGrupo)
        },

        _tiposSexo() {
            let data = this.meta.tiposSexo
            data.push({
                value: 3,
                text: 'AMBOS',
            })
            return data
        },
    },

    methods: {
        open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) this.getMeta()

            if(action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item));
                itemTmp.FechaInicioVigencia = item.FechaInicioVigencia? this.$moment(itemTmp.FechaInicioVigencia).format('YYYY-MM-DD'): null
                this.form.fill(itemTmp)

                console.log('edit', item, this.form.data())

            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaConsultorioForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data
                console.log(this.meta)
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getItem(id) {
            try {
                this.loading = true
                const {data} = await this.form.get(`${this.apiResource}/${id}`)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo recuperar los datos del consultorio')
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdDiagnostico}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnóstico registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnóstico actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnóstico eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style scoped>
    .seccion-title {
        width: 100%;
        display: block;
        font-weight: bold;
        padding-left: 20px;
    }
</style>
