<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="900"
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card>
            <v-card-title>

                        <v-icon v-if="icon" left>{{ icon }}</v-icon>
                        {{ title }}

                        <v-chip small class="ml-5 mt-1">IDD: {{ form.IdDistrito }}</v-chip>
                        <v-spacer></v-spacer>

                        <v-btn dark fab x-small color="error" @click="close()">
                            <v-icon >mdi-close</v-icon>
                        </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-1">
                    <v-row>
                    <v-col cols="12" sm="3" md="3">
                        <v-text-field outlined dense clearable
                            type="search"
                            label="Código"
                            v-model="form.Codigo"
                            hide-details="auto"
                            @search="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="9" md="9">
                        <v-text-field outlined dense clearable
                            type="search"
                            label="Nombre"
                            v-model="form.Nombre"
                            hide-details="auto"
                            @search="getData()"
                            autofocus
                        ></v-text-field>
                    </v-col>
                </v-row>

                    <v-data-table  dense
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        :search="search"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        mobile-breakpoint="0"
                    >
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon title="Seleccionar"
                                @click="onSelect(item)"
                            >
                                <v-icon>mdi-cursor-pointer</v-icon>
                            </v-btn>
                        </template>

                    </v-data-table>
            </v-card-text>
            <v-card-actions>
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
        </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-magnify',
            title: 'CENTROS POBLADOS',
            apiResource: '/common/search/centrosPoblados',
            loading: false,
            dialog: false,
            search: "",
            form: new Form({
                IdPuntoCarga: null,
                IdCuentaAtencion: null,
            }),

            headers: [
                { text: '', value: 'actions', align: 'center', width: 60 },
                { text: 'Código', value: 'IdCentroPoblado', width: 80 },
                { text: 'Nombre', value: 'Nombre',  },
                { text: 'Distrito', value: 'Distrito',  },
            ],

            form: new Form({
                Codigo: null,
                Nombre: null,
                IdDistrito: null,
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
            this.close()
        },

        open(IdDistrito=null) {
            this.dialog = true
            this.form.IdDistrito = IdDistrito

            console.log('open IdDistrito', IdDistrito)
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
