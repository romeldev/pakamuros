<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-row>
                    <v-col cols="12" class="d-flex">
                        <v-icon left>{{icon}}</v-icon>
                        <b class="mt-1">{{ title }}</b>

                        <v-btn small icon color="primary" class="ml-1 mt-1"
                            @click="onNew()">
                            <v-icon>mdi-plus</v-icon>
                        </v-btn>

                        <!-- <div style="width: 300px;">
                            <v-text-field dense outlined rounded clearable
                                class="ml-5"
                                label="Buscar documento | Nombre"
                                v-model="form.BuscarTexto"
                                hide-details="auto"
                                autofocus
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </div> -->

                        <v-spacer></v-spacer>



                        <v-btn dark fab x-small color="error" @click="close()" tabindex="-1">
                            <v-icon >mdi-close</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="10" sm="6" md="6">
                        <v-text-field dense outlined clearable
                                label="N° Documento | Nombre"
                                v-model="form.BuscarTexto"
                                hide-details="auto"
                                autofocus
                                @keyup.enter="getData()"
                            ></v-text-field>
                    </v-col>
                    <v-col cols="2" sm="2" md="2">
                        <v-btn fab small class="primary ml-2" @click="getData()">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col>
                    <v-col cols="12" sm="12" md="12" class="mb-2">
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            disable-sort
                            disable-filtering
                            disable-pagination
                            hide-default-footer
                            class="mt-2 elevation-2 rounded"
                        >
                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn @click="onSelect(item)" icon small title="Ver Admision">
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>
                            <template v-slot:[`item.FechaNacimiento`]="{ item }" >
                                {{  item.FechaNacimiento? $moment(item.FechaNacimiento).format('DD/MM/YYYY'): null }}
                            </template>
                        </v-data-table>
                    </v-col>
                    <v-col cols="12" sm="2" md="2">
                        <v-select dense outlined
                            v-model="itemsPerPage"
                            :items="[10, 25, 50, 100]"
                            label="Ítem por página"
                            hide-details="auto"
                            @change="getData()"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="10" md="10">
                        <v-pagination
                            v-model="page"
                            :length="pageCount"
                            total-visible="7"
                            @input="getData(false)"
                        ></v-pagination>
                    </v-col>
                </v-row>
            </v-card-text>
            <!-- <v-card-actions>
                <div style="width: 120px;">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Item por pagina"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </div>
                <v-pagination class="mx-auto"
                    v-model="page"
                    :length="pageCount"
                    total-visible="7"
                    @input="getData(false)"
                ></v-pagination>
            </v-card-actions> -->
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'BUSCAR - PACIENTE',
            apiResource: '/common/search/pacientes',
            dialog: false,

            form: new Form({
                BuscarTexto: null,
            }),

            loading: false,
            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            headers: [
                { text: '', value: 'actions', width: '50px', align: 'center' },
                { text: 'N° Documento', value: 'NroDocumento', align: 'center' },
                { text: 'Nombre', value: 'ApellidosNombres', align: 'center' },
                { text: 'Fecha Nacimiento', value: 'FechaNacimiento', align: 'center' },
            ],
        }
    },

    methods: {
        onNew() {
            this.$emit('click:new')
            this.close()
        },

        onSelect(data) {
            this.$emit('click:select', data)
            if(this.closeAfterSelect) this.close()
        },

        async open() {
            this.form.clear()
            this.form.reset()
            this.dialog = true
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.items = []
            this.page = 1
            this.pageCount = 0
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1

            try {
                this.loading = true
                const params = {
                    BuscarTexto: this.form.BuscarTexto,
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
                if (this.items.length == 1) {
                    this.onSelect(this.items[0])
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener los datos')
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style scoped>
.input-prepend >>> .v-input__prepend-outer {
    margin-top: 0px !important;
}
</style>
