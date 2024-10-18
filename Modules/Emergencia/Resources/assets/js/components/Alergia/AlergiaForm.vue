<template>
    <v-dialog v-model="dialog" width="550" scrollable persistent>
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Descripcion -->
                    <v-col cols="12">
                        <v-textarea dense rows="2"
                            label="Descripción" clearable
                            placeholder="Medicamentos o alimentos"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                        ></v-textarea>
                    </v-col>

                    <!-- Respuesta -->
                    <v-col cols="12">
                        <v-select dense
                            :items="tipoRespuestas"
                            label="Respuesta" clearable
                            v-model="form.Respuesta"
                            hide-details="auto"
                            :error="form.errors.has('Respuesta')"
                            :error-messages="form.errors.get('Respuesta')"
                        ></v-select>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='create'"
                >Crear</v-btn>

                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='edit'"
                >Actualizar</v-btn>

                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='delete'"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-mdi-allergy',
            title: 'PACIENTE - ALERGIA',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdAlergia: null,
                Descripcion: null,
                Respuesta: 'NO',
            }),

            index: null,
            action: null,

            meta: {},
            metaLoaded: false,
            loadingMeta: false,

            tipoRespuestas: [ 'NO', 'SI', 'NO ESPECIFICA']
        }
    },

    methods: {
        openForm({action, item, index}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index
            const itemTmp = JSON.parse(JSON.stringify(item))

            if(this.action!='create') {
                this.form.fill(itemTmp)
            }else {
                this.form.IdPaciente = itemTmp.IdPaciente
            }
            // if(!this.loadedMeta) this.getMeta()
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
            this.index = null
        },

        async onSubmit() {
            // if( this.action=='delete' && !confirm("¿Desea eliminar el registro?")) { return }
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/alergias`: `/emergencia/alergias/${this.form.IdAlergia}`
                const {data} = await this.form.submit(method, url)

                if( this.action== 'create'){
                    this.$toast('success', 'Alergia Registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Alergia Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Alergia Eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFormAlergias',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
