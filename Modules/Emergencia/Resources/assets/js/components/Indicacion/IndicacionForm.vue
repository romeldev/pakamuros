<template>
    <v-row class="ma-0" v-show="dialog">
        <v-col cols="12">
            <v-text-field dense outlined
                placeholder="Ingrese la descripción"
                v-model="form.Descripcion"
                hide-details="auto"
                :error="form.errors.has('Descripcion')"
                :error-messages="form.errors.get('Descripcion')"
                @keyup.enter="onSubmit"
                :disabled="saving"
                ref="Descripcion"
            >
                <template v-slot:append-outer>
                    <v-btn icon small
                        v-if="action==='create'"
                        color="primary"
                        title="Agregar"
                        @click="onSubmit"
                        :loading="saving"
                    >
                        <v-icon>mdi-plus</v-icon>
                    </v-btn>
                    <v-btn icon small
                        v-if="action==='edit'"
                        color="success"
                        title="Modificar"
                        @click="onSubmit"
                        :loading="saving"
                    >
                        <v-icon>mdi-pencil</v-icon>
                    </v-btn>
                    <v-btn icon small
                        v-if="action==='edit'"
                        color="default"
                        title="Limpiar"
                        @click="onClear()"
                        :loading="saving"
                    >
                        <v-icon>mdi-broom</v-icon>
                    </v-btn>
                </template>
            </v-text-field>
        </v-col>
        {{  form.data() }}
    </v-row>
</template>

<script>
export default {
    data() {
        return {
            action: null,
            apiResource: '/emergencia/evolucion-indicaciones',
            saving: false,
            dialog:false,
            form: new Form({
                IdIndicacion: null,
                IdEvolucion: null,
                Descripcion: null,
            }),
        }
    },

    methods: {
        onClear() {
            this.close()
            this.$emit('click:clear')
        },

        open({action, item}) {
            this.action = action
            this.dialog = true

            if(action!=='create') {
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }else {
                this.form.IdEvolucion = item.IdEvolucion
            }

            this.$nextTick(() => {
                this.$refs.Descripcion.focus()
            })
        },

        close() {
            this.form.reset()
            this.form.clear()
            this.action = null
            this.diaglo = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdIndicacion}`
                const {data} = await this.form.submit(method, url)


                const action = this.action
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Indicación registrada!')
                    this.close()
                    this.$emit('submited', { action: action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Indicación actualizada!')
                    this.close()
                    this.$emit('submited', { action: action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Indicación eliminada!')
                    this.close()
                    this.$emit('submited', { action: action, item: this.form.data() })
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        
    }
}
</script>

<style>

</style>