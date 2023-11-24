<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="700"
    >
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-row class="pt-3">
                    <v-col cols="12">
                        <v-row>
                            <!-- Codigo -->
                            <v-col cols="4">
                                <v-text-field dense outlined
                                    label="Codigo"
                                    v-model="form.Codigo"
                                    hide-details="auto"
                                    :error="form.errors.has('Codigo')"
                                    :error-message="form.errors.get('Codigo')"
                                    @keyup.enter="getData()"
                                ></v-text-field>
                            </v-col>
                            <!-- Descripcion -->
                            <v-col cols="8">
                                <v-text-field dense outlined
                                    label="Descripción"
                                    v-model="form.Descripcion"
                                    hide-details="auto"
                                    :error="form.errors.has('Descripcion')"
                                    :error-message="form.errors.get('Descripcion')"
                                    @keyup.enter="getData()"
                                >
                                    <template #append-outer>
                                        <v-icon @click="getData()"  tabindex="-1">mdi-magnify</v-icon>
                                    </template>
                                </v-text-field>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text>
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    disable-filtering
                    disable-sort
                    disable-pagination
                    hide-default-footer
                >
                    <template v-slot:[`item.esActivo`]="{ item }" >
                        <v-icon color="success" small
                            v-if="item.esActivo=='1'"
                        >mdi-check</v-icon>
                    </template>

                    <template v-slot:[`item.select`]="{ item }" >
                        <v-btn icon @click="onSelect(item)" title="Seleccionar">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>

                </v-data-table>
            </v-card-text>
            <v-card-actions>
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

    props: {
        closeAffterSelect: {
            type: Boolean,
            default: true,
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'DIAGNÓSTICOS',
            loading: false,
            dialog: false,
            form: new Form({
                Codigo: null,
                Descripcion: null,
            }),

            headers: [
                { text: '', value: 'select', align: 'center', width: 60 },
                { text: 'CÓDIGO', value: 'Codigo', width: 120 },
                { text: 'DESCRIPCION', value: 'Descripcion' },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,
        }
    },

    methods: {

        onSelect(item) {
            this.$emit('select', item)
            if(this.closeAffterSelect) this.close()
        },

        async open(){
            this.dialog = true
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.items = [],
            this.itemsPerPage = 10,
            this.pageCount = 0,
            this.page = 1,
            this.dialog = false
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                this.items = []
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get('/common/search/diagnosticos', {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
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