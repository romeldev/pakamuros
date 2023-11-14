<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card>
            <v-card-title>
                <v-icon left>mdi-printer</v-icon>
                {{  title }}

                <v-btn small icon color="primary" class="ml-3" @click="addNew" v-if="multiple">
                    <v-icon>mdi-plus</v-icon>
                </v-btn>
                <v-spacer></v-spacer>

                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="my-0"></v-divider>
            <v-card-text class="pa-0">
                <v-data-table
                    :headers="headers"
                    :items="form.items"
                    disable-filtering
                    disable-pagination
                    disable-sort
                    hide-default-footer
                >
                    <template v-slot:[`item.source`]="{ item, index }" >
                        <v-select outlined dense
                            :items="sources"
                            v-model="item.source"
                            placeholder="Fuente"
                            hide-details="auto"
                            :errors="form.errors.has(`items.${index}.source`)"
                            :error-messages="form.errors.get(`items.${index}.source`)"
                            @change="item.content = null"
                        ></v-select>
                    </template>
                    <template v-slot:[`item.content`]="{ item, index }" >

                        <v-text-field outlined dense v-if="item.source == 'url'"
                            clearable
                            v-model="item.content"
                            placeholder="Contenido"
                            hide-details="auto"
                            :errors="form.errors.has(`items.${index}.content`)"
                            :error-messages="form.errors.get(`items.${index}.content`)"
                            append-icon="mdi-web"
                            type="url"
                        ></v-text-field>

                        <v-file-input outlined dense v-else
                            placeholder="Contenido"
                            hide-details="auto"
                            :errors="form.errors.has(`items.${index}.content`)"
                            :error-messages="form.errors.get(`items.${index}.content`)"
                            append-icon="mdi-link"
                            prepend-icon=""
                            accept="application/pdf"
                            @change="onFileChange($event, item)"
                        ></v-file-input>

                    </template>
                    <template v-slot:[`item.printer`]="{ item, index }" >
                        <select-printer outlined dense
                            v-model="item.printer"
                            placeholder="Impresora"
                            hide-details="auto"
                            :errors="form.errors.has(`items.${index}.printer`)"
                            :error-messages="form.errors.get(`items.${index}.printer`)"
                        ></select-printer>
                    </template>

                    <template v-slot:[`item.actions`]="{ index }" >
                        <v-btn small icon color="grey" @click="form.items.splice(index, 1)">
                            <v-icon small>mdi-delete</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
                
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" text @click="onSend" :loading="loading">Enviar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import SelectPrinter from '../Select/SelectPrinter.vue'

export default {
    props: {
        multiple: {
            type: Boolean,
            default: false,
        },
    },

    components: {
        SelectPrinter,
    },
    data() {
        return {
            icon: 'mdi-printer',
            title: 'IMPRESION',
            apiResource: '/soporte/printers/send/print',
            saving: false,
            loading: false,
            dialog: false,


            sources: [
                { text: 'URL', value: 'url' },
                { text: 'Archivo', value: 'file' },
            ],

            form: new Form({
                items: [
                    {
                        source: 'url',
                        content: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
                        printer: null,
                    },
                    {
                        source: 'file',
                        content: 'file1.pdf',
                        printer: null,
                    },
                ],
            }),

            headers: [
                { text: 'Fuente', value: 'source', width: '150', align: 'center' },
                { text: 'Contenido', value: 'content' },
                { text: 'Impresora', value: 'printer', width: '250', align: 'center' },
                { text: '', value: 'actions', width: '50', align: 'center' },
            ]
        }
    },


    methods: {

        open(items=[]){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.form.items = items
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        addNew() {
            this.form.items.push({
                source: null,
                content: null,
                printer: null,
            })
        },
        
        onFileChange(file, item) {
            if( file){
                let reader = new FileReader()
                reader.readAsDataURL(file)
                reader.onload = () => {
                    const dataURL = reader.result;
                    const base64Content = dataURL.split(',')[1];
                    item.content = base64Content;
                }
            }else {
                item.content = null
            }
        },

        async onSend() {
            try {
                this.loading = true
                const {data} = await this.form.post(this.apiResource)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

