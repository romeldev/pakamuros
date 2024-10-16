<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <v-icon color="warning" class="mr-3">{{ icon }}</v-icon>
                {{ title }}

                <v-spacer></v-spacer>

                <v-btn dark fab x-small color="error" @click="close">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">

                <v-row class="ma-3">
                    <v-col cols="12">
                        <v-textarea dense outlined
                            rows="3"
                            label="Descripcion"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                        >
                            <template #append-outer>
                                <v-btn icon class="info" dark @click="onSubmit()" v-if="action=='create'" :loading="saving">
                                    <v-icon>mdi-plus</v-icon>
                                </v-btn>
                                <v-btn icon class="success" dark @click="onSubmit()" v-if="action=='edit'" :loading="saving">
                                    <v-icon>mdi-update</v-icon>
                                </v-btn>
                                <v-btn icon class="error" dark @click="onSubmit()" v-if="action=='delete'" :loading="saving">
                                    <v-icon>mdi-delete</v-icon>
                                </v-btn>
                            </template>
                        </v-textarea>
                    </v-col>
                </v-row>

                <v-data-table dense
                    :headers="headers"
                    :items="items"
                >
                    <template v-slot:[`item.Fecha`]="{ item }" >
                        {{ $moment(item.Fecha).format('DD/MM/YYYY HH:mm') }}
                    </template>

                    <template v-slot:[`item.actions`]="{ item }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                v-if="$canItem('FuaObservaciones', 'Modificar') || $canItem('FuaObservaciones', 'Eliminar')"
                            >
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list class="py-0" dense>
                            <v-list-item @click="clickCrud('edit', item)" v-if="$canItem('FuaObservaciones', 'Modificar')">
                                <v-list-item-title>Actualizar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item)" v-if="$canItem('FuaObservaciones', 'Eliminar')">
                                <v-list-item-title>Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
                </v-data-table>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        items: { type: Array, default: () => [] },
        IdFua: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-alert',
            title: 'OBSERVACIONES',
            dialog: false,
            apiResource: '/sis/fuas-observaciones',

            headers: [
                { text: 'ID', value: 'IdObservacion', width: 40 },
                { text: 'FECHA', value: 'Fecha', width: 150 },
                { text: 'DESCRIPCIÓN', value: 'Descripcion' },
                { text: 'USUARIO', value: 'Usuario', width: 200 },
                { text: '', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                IdObservacion: null,
                IdFua: null,
                IdUsuario: null,
                Fecha: null,
                Tipo: null,
                Descripcion: null,
            }),

            saving: false,
            action: null,
        }
    },

    methods: {
        open() {
            this.dialog = true
            this.form.IdFua = this.IdFua
            this.clickCrud('create')
        },

        close() {
            this.dialog = false
        },

        clickCrud(action, item=null) {
            this.form.clear()
            this.form.reset()
            this.action = action

            if(action!='create'){
                const itemTmp = JSON.parse(JSON.stringify(item));
                this.form.fill(itemTmp)
            }else {
                this.form.IdFua = this.IdFua
            }
        },

        updateItem(action, item){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdObservacion == item.IdObservacion)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdObservacion == item.IdObservacion)
                this.items.splice(foundIndex, 1, item)
            }
        },


        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdObservacion}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Observación registrada!')
                    this.$emit('submited', { action: this.action, item: data.data})
                    this.updateItem(this.action, data.data)
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Observación actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data})
                    this.updateItem(this.action, data.data)

                }else if( this.action== 'delete'){
                    this.$toast('info', 'Observación eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data()})
                    this.updateItem(this.action, this.form.data())
                }

                this.clickCrud('create')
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
