<template>
    <v-card outlined width="500" class="mx-auto">
        <v-card-title>

            <v-icon left>mdi-printer</v-icon>
            Imprimir

            <v-btn small icon color="primary" class="ml-3">
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="my-0"></v-divider>
        <v-card-text>

            <v-row>
                <v-col cols="12" v-for="(item, key) in form.items" :key="key">
                    <v-card outlined>
                        <v-card-text>
                            <v-row>
                                <v-col cols="12">
                                    <select-printer outlined dense
                                        v-model="form.items[key].printer"
                                        label="Impresora"
                                        hide-details="auto"
                                        :errors="form.errors.has(`files.${key}.printer`)"
                                        :error-messages="form.errors.get(`files.${key}.printer`)"
                                    ></select-printer>
                                </v-col>
                                <v-col cols="12">
                                    <v-select outlined dense
                                        :items="sources"
                                        v-model="form.items[key].source"
                                        label="Fuente"
                                        hide-details="auto"
                                        :errors="form.errors.has(`files.${key}.source`)"
                                        :error-messages="form.errors.get(`files.${key}.source`)"
                                    ></v-select>
                                </v-col>
                                <v-col cols="12" v-if="form.items[key].source == 'url'">
                                    <v-text-field outlined dense
                                        v-model="form.items[key].content"
                                        label="Contenido URL"
                                        hide-details="auto"
                                        :errors="form.errors.has(`files.${key}.content`)"
                                        :error-messages="form.errors.get(`files.${key}.content`)"
                                        append-icon="mdi-web"
                                        type="url"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12" v-if="form.items[key].source == 'file' ">
                                    <v-file-input outlined dense
                                        label="Contenido FILE"
                                        hide-details="auto"
                                        :errors="form.errors.has(`files.${key}.content`)"
                                        :error-messages="form.errors.get(`files.${key}.content`)"
                                        append-icon="mdi-link"
                                        prepend-icon=""
                                        accept="application/pdf"
                                        @change="onFileChange($event, item)"
                                    ></v-file-input>
                                </v-col>
                            </v-row>
                        </v-card-text>
                        <v-card-actions></v-card-actions>
                    </v-card>
                </v-col>
            </v-row>
            
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

import SelectPrinter from '@moduleCommon/components/Select/SelectPrinter.vue'

export default {
    components: {
        SelectPrinter,
    },

    data() {
        return {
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

            headers: {
                
            }
        }
    },

    computed: {
        ...mapState({
            printers: state => state.printer.printers,
        }),
    },

    mounted() {
        console.log(this.printers)
    },

    methods: {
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
        }
    }
}
</script>

<style>

</style>
