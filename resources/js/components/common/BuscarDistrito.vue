<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="750"
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card>
            <v-card-title>
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pt-2">
            <v-row dense>
                    <v-col cols="12" sm="3" md="3">
                        <v-text-field outlined dense clearable
                            type="search"
                            label="Código"
                            v-model="form.Codigo"
                            hide-details="auto"
                            @search="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="10" sm="7" md="7">
                        <v-text-field outlined dense clearable
                            type="search"
                            label="Nombre"
                            v-model="form.Nombre"
                            hide-details="auto"
                            @search="getData()"
                            autofocus
                        ></v-text-field>
                    </v-col>
                    <v-col cols="2" md="2" sm="2" class="text-left">
                        <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    <v-col cols="12" sm="12" md="12" class="mb-2">
                        <v-data-table  dense
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            :search="search"
                            disable-filtering
                            disable-pagination
                            disable-sort
                            hide-default-footer
                            class="mt-2 elevation-2 rounded"
                        >
                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn icon title="Seleccionar"
                                    @click="onSelect(item)"
                                >
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>

                        </v-data-table>
                    </v-col>
                    <v-col cols="12" sm="2" md="2">
                        <v-select dense outlined
                            v-model="itemsPerPage"
                            :items="[10, 25, 50, 100]"
                            label="Ítems por página"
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
    data() {
        return {
            icon: 'mdi-magnify',
            title: 'DISTRITOS',
            apiResource: '/common/search/distritos',
            loading: false,
            dialog: false,
            search: "",
            form: new Form({
                IdPuntoCarga: null,
                IdCuentaAtencion: null,
            }),

            headers: [
                { text: '', value: 'actions', align: 'center', width: 60 },
                { text: 'Código', value: 'IdDistrito', align: 'center', },
                { text: 'Distrito', value: 'Nombre',  },
                { text: 'Provincia', value: 'Provincia',  },
                { text: 'Departamento', value: 'Departamento',  },
            ],

            form: new Form({
                Codigo: null,
                Nombre: null,
            }),

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
        }
    },

    methods: {
        onSelect(data) {
            this.$emit('select', data)
            this.$emit('click:select', data)
            this.close()
        },

        open() {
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
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
