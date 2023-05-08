<template>
    <v-dialog v-model="dialog" width="512" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Diagnosticos -->
                    <!-- <v-col cols="12">
                        <ul>
                            <b>DX:</b>
                            <li v-for="(dx, key) in Diagnosticos" :key="key">
                                <i>
                                    {{ dx.Codigo }} - {{ dx.Diagnostico }} ({{dx.SubClasificacionDx}})
                                </i>
                            </li>
                        </ul>
                    </v-col> -->

                    <!-- Fecha -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                            readonly
                        ></v-text-field>
                    </v-col>

                    <!-- TipoTerapia -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="meta.tiposTerapias"
                            item-value="IdTipoTerapia"
                            item-text="Descripcion"
                            label="Tipo de terapia"
                            v-model="form.IdTipoTerapia"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoTerapia')"
                            :error-messages="form.errors.get('IdTipoTerapia')"
                            @change="form.IdTerpia=null"
                        ></v-select>
                    </v-col>

                    <!-- IdTerapia -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="meta.terapias.filter(x => x.IdTipoTerapia==form.IdTipoTerapia)"
                            item-value="IdTerapia"
                            item-text="Descripcion"
                            label="Terapia/Procedimiento"
                            v-model="form.IdTerapia"
                            hide-details="auto"
                            :error="form.errors.has('IdTerapia')"
                            :error-messages="form.errors.get('IdTerapia')"
                        ></v-autocomplete>
                    </v-col>

                    <!-- Frecuencia -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Frecuencia"
                            v-model="form.Frecuencia"
                            hide-details="auto"
                            :error="form.errors.has('Frecuencia')"
                            :error-messages="form.errors.get('Frecuencia')"
                        ></v-text-field>
                    </v-col>

                    <!-- Cantidad -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Número de sesiones"
                            v-model="form.Cantidad"
                            hide-details="auto"
                            :error="form.errors.has('Cantidad')"
                            :error-messages="form.errors.get('Cantidad')"
                        ></v-text-field>
                    </v-col>

                    <!-- Indicaciones -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="5"
                            label="Indicaciones"
                            v-model="form.Indicaciones"
                            hide-details="auto"
                            :error="form.errors.has('Indicaciones')"
                            :error-messages="form.errors.get('Indicaciones')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Guardar</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        readMode: { type: Boolean, default: false },
        Diagnosticos: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-gymnastics',
            title: 'ORDEN DE TERAPIA',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/externa/terapias-ordenes',

            filtro: new Form({
                TipoTerapia: null,
                Terapia: null,
            }),

            form: new Form({
                IdOrden: null,
                Estado: 1, // REGISTRADO
                IdAtencion: null,
                IdServicio: null,
                IdMedico: null,
                Fecha: null,
                Indicaciones: null,

                IdTipoTerapia: null,
                IdTerapia: null,
                Cantidad: null,
                Frecuencia: null,
            }),

            index: null,
            action: null,

            meta: {
                tiposTerapias: [],
                terapias: [],
            },
            loadingMeta: false,
            loadedMeda: false,
        }
    },

    mounted() {
        // this.open({
        //     action: 'create',
        //     item: {
        //         IdAtencion: 460407,
        //         IdEmpleado: 4792,
        //         SecuenciaEstancia: 2,
        //     },
        //     index: 0,
        // })
    },

    methods: {


        async open({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if(action==='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.IdServicio = item.IdServicio
                this.form.IdMedico = item.IdMedico
                this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
            }else{
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
            }

            if(!this.loadedMeta){
                await this.getMeta()
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaTerapiaForm',
                }
                const {data} = await axios.get(`/externa/common`, {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdOrden}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Terapia registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Terapia actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Terapia eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.$emit('submited', { item: data.data })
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
    .text-center >>> input {
        text-align: center
    }
</style>
