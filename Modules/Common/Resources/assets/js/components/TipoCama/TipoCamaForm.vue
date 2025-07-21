<template>
    <v-dialog v-model="dialog" width="600" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card outlined>
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="4" sm="3" md="3">
                        <v-text-field
                        dense outlined type="number" 
                        v-model="form.IdTipoCama"
                        hide-details="auto" label="ID"
                        :error="form.errors.has('IdTipoCama')"
                        :error-messages="form.errors.get('IdTipoCama')"
                        :loading="loading"
                        :readonly="action !='create'"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="8" sm="9" md="9">
                        <v-text-field
                            dense outlined type="text"
                            label="Descripción"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                            :loading="loading"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" v-if="action == 'create'" @click="onSubmit()" :loading="saving">
                    Crear
                </v-btn>
                <v-btn color="success" v-if="action == 'edit'" @click="onSubmit()" :loading="saving">
                    Actualizar
                </v-btn>
                <v-btn color="error" v-if="action == 'delete'" @click="onSubmit()" :loading="saving">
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
            icon: 'mdi-bunk-bed',
            title: 'TIPO DE CAMA',
            apiResource: '/common/tipocama',
            
            dialog: false,
            action: null,
            saving: false,
            loading: false,

            form: new Form({
                IdTipoCama: null,
                Descripcion: null,
            }),
        };
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        }
    },

    methods: {
        async open({ action, item = null }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if (action !== 'create') {
                const itemTemp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTemp)
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },
        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : this.action == 'delete' ? 'DELETE' : 'POST';
                const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdTipoCama}`
                const { data } = await this.form.submit(method, url)

                if (this.action == 'create') {
                    this.$toast('success', 'Tipo de Cama Registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex }) } 
                else if (this.action == 'edit') {
                    this.$toast('success', 'Tipo de Cama Actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex }) } 
                else if (this.action == 'delete') {
                    this.$toast('info', 'Tipo de Cama Eliminada!');
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex }) }
                this.close() // Asegúrate de cerrar el formulario después de la operación exitosa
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

</style>
