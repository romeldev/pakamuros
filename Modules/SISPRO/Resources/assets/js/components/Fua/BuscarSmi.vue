<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="700"
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" dark fab x-small color="error">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <!-- Codigo -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            label="Código" clearable
                            v-model="form.Codigo"
                            hide-details="auto"
                            :error="form.errors.has('Codigo')"
                            :error-message="form.errors.get('Codigo')"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <!-- Descripcion -->
                    <v-col cols="10" sm="6">
                        <v-text-field dense outlined
                            label="Descripción" clearable
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-message="form.errors.get('Descripcion')"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="2" md="2" sm="2" class="text-left">
                        <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    <v-col cols="12" class="mb-2 mt-2">
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            disable-sort
                            disable-filtering
                            disable-pagination
                            hide-default-footer
                            class="elevation-2 rounded"
                        >
                            <template v-slot:[`item.select`]="{ item }" >
                                <v-btn icon @click="selectItem(item)" title="Seleccionar">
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
                            total-visible="5"
                            @input="getData(false)"
                        ></v-pagination>
                    </v-col>
                </v-row>
            </v-card-text>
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
            title: 'ACTIVIDADES PREVENTIVAS',
            loading: false,
            dialog: false,

            form: new Form({
                Codigo: null,
                Descripcion: null,
            }),

            headers: [
                { value: 'select', text: 'Seleccionar', width: 40, align: 'center' },
                { value: 'Codigo', text: 'Código', width: 120, align: 'center' },
                { value: 'Descripcion', text: 'Descripción' },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            meta: {},
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    methods: {
        selectItem(data) {
            this.$emit('click:select', data)

            if (this.closeAfterSelect) {
                this.close()
            }
        },

        open() {
            this.form.clear()
            this.form.reset()
            this.dialog = true
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.items = []
            this.pageCount = 0
            this.page = 1
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                // this.items = []
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get('/common/search/smis', {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
                this.loading = true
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
