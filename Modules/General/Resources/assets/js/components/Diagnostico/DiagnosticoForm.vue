<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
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
                <v-row>
                    <!-- IdCapitulo -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="meta.capitulos"
                            label="Capítulo"
                            :clearable="clearable"
                            :readonly="readonly"
                            v-model="form.IdCapitulo"
                            hide-details="auto"
                            :error="form.errors.has('IdCapitulo')"
                            :error-messages="form.errors.get('IdCapitulo')"
                            :loading="loadingMeta"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdGrupo -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="_grupos"
                            label="Grupo"
                            :clearable="clearable"
                            :readonly="readonly"
                            v-model="form.IdGrupo"
                            hide-details="auto"
                            :error="form.errors.has('IdGrupo')"
                            :error-messages="form.errors.get('IdGrupo')"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdCategoria -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="_categorias"
                            label="Categoría"
                            :clearable="clearable"
                            :readonly="readonly"
                            v-model="form.IdCategoria"
                            hide-details="auto"
                            :error="form.errors.has('IdCategoria')"
                            :error-messages="form.errors.get('IdCategoria')"
                        ></v-autocomplete>
                    </v-col>


                    <!-- CodigoCIE10 -->
                    <v-col cols="6" sm="3">
                        <v-text-field dense outlined
                            label="Código CIE10"
                            :clearable="clearable"
                            :readonly="readonly"
                            v-model="form.CodigoCIE10"
                            hide-details="auto"
                            :error="form.errors.has('CodigoCIE10')"
                            :error-messages="form.errors.get('CodigoCIE10')"
                        ></v-text-field>
                    </v-col>
                    <!-- CodigoSis -->
                    <v-col cols="6" sm="3">
                        <v-text-field dense outlined
                            label="Código SIS"
                            :clearable="clearable"
                            :readonly="readonly"
                            v-model="form.CodigoSis"
                            hide-details="auto"
                            :error="form.errors.has('CodigoSis')"
                            :error-messages="form.errors.get('CodigoSis')"
                        ></v-text-field>
                    </v-col>

                     <!-- Codigo HIS -->
                    <v-col cols="6" sm="3">
                        <v-text-field dense outlined
                            label="Código HIS"
                            :clearable="clearable"
                            :readonly="readonly"
                            v-model="form.CodigoHis"
                            hide-details="auto"
                            :error="form.errors.has('CodigoHis')"
                            :error-messages="form.errors.get('CodigoHis')"
                        ></v-text-field>
                    </v-col>
                    <!-- CodigoExportacion -->
                    <v-col cols="6" sm="3">
                        <v-text-field dense outlined
                            label="Código EXP"
                            :clearable="clearable"
                            :readonly="readonly"
                            v-model="form.CodigoExportacion"
                            hide-details="auto"
                            :error="form.errors.has('CodigoExportacion')"
                            :error-messages="form.errors.get('CodigoExportacion')"
                        ></v-text-field>
                    </v-col>

                    <!-- Descripcion -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Descripción"
                            :clearable="clearable"
                            :readonly="readonly"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                        ></v-text-field>
                    </v-col>

                    <!-- DescripcionMINSA -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Descripción MINSA"
                            v-model="form.DescripcionMINSA"
                            hide-details="auto"
                            :clearable="clearable"
                            :readonly="readonly"
                            :error="form.errors.has('DescripcionMINSA')"
                            :error-messages="form.errors.get('DescripcionMINSA')"
                        ></v-text-field>
                    </v-col>

                     <!-- FechaInicioVigencia -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            type="date"
                            label="F. Vigencia"
                            v-model="form.FechaInicioVigencia"
                            hide-details="auto"
                            :clearable="clearable"
                            :readonly="readonly"
                            :error="form.errors.has('FechaInicioVigencia')"
                            :error-messages="form.errors.get('FechaInicioVigencia')"
                        ></v-text-field>
                    </v-col>
                    <!-- EsActivo -->
                    <v-col cols="6" sm="4">
                        <v-checkbox dense outlined
                            label="Habilitado"
                            class="custom-checkbox"
                            :readonly="action !='edit'"
                            v-model="form.EsActivo"
                            hide-details="auto"
                            :error="form.errors.has('EsActivo')"
                            :error-messages="form.errors.get('EsActivo')"
                        ></v-checkbox>
                    </v-col>
                    <!-- Restriccion -->
                    <v-col cols="6" sm="4">
                        <v-checkbox dense outlined
                            label="Restricciones"
                            class="custom-checkbox"
                            :readonly="readonly"
                            v-model="form.Restriccion"
                            hide-details="auto"
                            :error="form.errors.has('Restriccion')"
                            :error-messages="form.errors.get('Restriccion')"
                        ></v-checkbox>
                    </v-col>
                    <!-- Tipo Actividad His-->
                    <!--v-col cols="12" sm="6">
                        <v-autocomplete dense outlined clearable
                            :items="meta.tiposActividad"
                            label="Tipo Actividad His"
                            v-model="form.IdTipoActividad"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoActividad')"
                            :error-messages="form.errors.get('IdTipoActividad')"
                        ></v-autocomplete>
                    </v-col-->
                    <!-- Percxapita-->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            label="Diagnóstico Per Cápita"
                            v-model="form.PerCapita"
                            hide-details="auto"
                            :clearable="clearable"
                            :readonly="readonly"
                            :error="form.errors.has('PerCapita')"
                            :error-messages="form.errors.get('PerCapita')"
                        ></v-text-field>
                    </v-col>

                    <!-- Bloque Restriccion -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-text>
                                <v-row>
                                    <!-- IdTipoSexo -->
                                    <v-col cols="12" sm="4">
                                        <v-select dense outlined
                                            :items="meta.sexos"
                                            label="Sexo"
                                            :clearable="clearable"
                                            :readonly="readonly"
                                            v-model="form.IdTipoSexo"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoSexo')"
                                            :error-messages="form.errors.get('IdTipoSexo')"
                                        ></v-select>
                                    </v-col>
                                    <!-- EdadMinDias -->
                                    <v-col cols="6" sm="4">
                                        <v-text-field dense outlined
                                            type="number"
                                            :clearable="clearable"
                                            :readonly="readonly"
                                            label="Edad mínima"
                                            v-model="form.EdadMinDias"
                                            hide-details="auto"
                                            :error="form.errors.has('EdadMinDias')"
                                            :error-messages="form.errors.get('EdadMinDias')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- EdadMaxDias -->
                                    <v-col cols="6" sm="4">
                                        <v-text-field dense outlined
                                            type="number"
                                            :clearable="clearable"
                                            :readonly="readonly"
                                            label="Edad máxima"
                                            v-model="form.EdadMaxDias"
                                            hide-details="auto"
                                            :error="form.errors.has('EdadMaxDias')"
                                            :error-messages="form.errors.get('EdadMaxDias')"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- Morbilidad -->
                                    <v-col cols="6" sm="4">
                                        <v-checkbox dense outlined
                                            label="Morbilidad"
                                            class="custom-checkbox"
                                            v-model="form.Morbilidad"
                                            hide-details="auto"
                                            :readonly="readonly"
                                            :error="form.errors.has('Morbilidad')"
                                            :error-messages="form.errors.get('Morbilidad')"
                                        ></v-checkbox>
                                    </v-col>
                                    <!-- Intrahospitalario -->
                                    <v-col cols="6" sm="4">
                                        <v-checkbox dense outlined
                                            label="Intrahospitalario"
                                            class="custom-checkbox"
                                            v-model="form.Intrahospitalario"
                                            hide-details="auto"
                                            :readonly="readonly"
                                            :error="form.errors.has('Intrahospitalario')"
                                            :error-messages="form.errors.get('Intrahospitalario')"
                                        ></v-checkbox>
                                    </v-col>
                                    <!-- Gestacion -->
                                    <v-col cols="6" sm="4">
                                        <v-checkbox dense outlined
                                            label="Gestación"
                                            class="custom-checkbox"
                                            :readonly="readonly"
                                            v-model="form.Gestacion"
                                            hide-details="auto"
                                            :error="form.errors.has('Gestacion')"
                                            :error-messages="form.errors.get('Gestacion')"
                                        ></v-checkbox>
                                    </v-col>

                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>

                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Actualizar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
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
            title: 'DIAGNÓSTICO',
            apiResource: '/general/diagnosticos',
            dialog: false,
            saving: false,

            form: new Form({
                IdDiagnostico: null,
                CodigoCIE2004: null,
                Descripcion: null,

                IdCapitulo: null,
                IdGrupo: null,
                IdCategoria: null,

                CodigoExportacion: null,
                // CodigoCIE9: null,
                CodigoCIE10: null,

                Gestacion: null,
                Morbilidad: null,
                Intrahospitalario: null,
                Restriccion: true,
                EdadMaxDias: null,
                EdadMinDias: null,
                IdTipoSexo: null,
                ClaseDxHIS: null,
                PerCapita: null,
                DescripcionMINSA: null,
                codigoCIEsinPto: null,
                FechaInicioVigencia: null,
                EsActivo: true,
                CodigoSis: null,
                IdTipoActividad: null,
                CodigoHis: null,
            }),

            action: null,

            meta: {
                sexos: [],
                capitulos: [],
                grupos: [],
                categorias: [],
                tiposActividad: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        _grupos() {
            return this.meta.grupos.filter(item => item.IdCapitulo==this.form.IdCapitulo)
        },

        _categorias() {
            return this.meta.categorias.filter(item => item.IdGrupo==this.form.IdGrupo)
        },
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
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
                    service: 'getMetaDiagnosticoForm',
                }
                const {data} = await this.form.get('/general/common', {params})
                this.meta = data
                console.log(this.meta)
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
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
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
