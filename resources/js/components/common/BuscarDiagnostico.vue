<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="900"
    >
        <v-card>
            <v-card-title>
                <v-row no-gutters>
                    <v-col cols="12" class="d-flex">
                        <v-icon v-if="icon" left>{{ icon }}</v-icon>
                        {{ title }}
                        <v-spacer></v-spacer>
                        <v-btn @click="closeForm()" icon>
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>
                    <v-col cols="12">
                        <v-row class="pt-3">
                            <v-col cols="12">
                                <v-row>
                                    <!-- Codigo -->
                                    <v-col cols="12" sm="5">
                                        <v-text-field dense outlined
                                            type="search"
                                            label="Codigo"
                                            v-model="form.Codigo"
                                            hide-details="auto"
                                            :error="form.errors.has('Codigo')"
                                            :error-messages="form.errors.get('Codigo')"
                                            @search="onSearch()"
                                        ></v-text-field>
                                    </v-col>
                                    <v-col cols="12" sm="5">
                                        <v-text-field dense outlined
                                            type="search"
                                            label="Descripcion"
                                            v-model="form.Descripcion"
                                            hide-details="auto"
                                            :error="form.errors.has('Descripcion')"
                                            :error-messages="form.errors.get('Descripcion')"
                                            @search="onSearch()"
                                            ref="descripcion"
                                        ></v-text-field>
                                    </v-col>

                                    <v-col cols="2">
                                        <v-btn-toggle dense>
                                            <v-btn @click="onSearch()">
                                                <v-icon>mdi-magnify</v-icon>
                                            </v-btn>

                                            <v-btn @click="clearFiltro()">
                                                <v-icon>mdi-broom</v-icon>
                                            </v-btn>
                                        </v-btn-toggle>
                                    </v-col>
                                </v-row>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-data-table
                            :headers="headers"
                            :items="items"
                            disable-filtering
                            disable-sort
                            :loading="loading"
                            :options.sync="options"
                            :server-items-length="totalItems"
                        >
                            <template v-slot:[`item.esActivo`]="{ item }" >
                                <v-icon color="success" small
                                    v-if="item.esActivo=='1'"
                                >mdi-check</v-icon>
                            </template>

                            <template v-slot:[`item.select`]="{ item }" >
                                <v-btn icon @click="selectItem(item)" title="Seleccionar">
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>

                        </v-data-table>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-cube',
            title: 'Buscar Diagnostico',
            loading: false,
            dialog: false,
            form: new Form({
                Codigo: null,
                Descripcion: null,
            }),

            headers: [
                { value: 'select', text: '', width: '40', align: 'center' },
                { value: 'CodigoCIE10', text: 'CIE-10' , width: '80', align: 'center' },
                { value: 'Descripcion', text: 'Descripcion' },
            ],

            items: [],

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,
        }
    },

    watch: {
        options: {
            deep: true,
            handler (value) {
                this.getData()
            },
        },
    },

    mounted() {
    },

    methods: {
        selectItem(item) {
            this.$emit('click:select', item)
        },

        openForm() {
            this.dialog = true
            setTimeout(() => {
                this.$refs.descripcion.focus();
            }, 200)
        },

        closeForm() {
            // this.clearForm();
            this.dialog = false
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.options.page = 1
            this.getData()
        },

        onSearch() {
            if(this.options.page==1){
                // console.log('busca con pagina=1')
                this.getData()
            }else{
                // console.log('busca reiniciando pagina')
                this.options.page = 1 //busca en automatico
            }
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.options.page,
                    itemsPerPage: this.options.itemsPerPage,
                    servicio: 'diagnosticos'
                }
                const {data} = await this.form.get('/buscar/diagnosticos', {params})
                console.log(data)
                this.items = data.data
                this.totalItems = data.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>
