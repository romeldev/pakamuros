<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="900"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row class="py-1">
                    <!-- Codigo -->
                    <v-col cols="12" sm="4">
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
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            label="Descripcion"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-message="form.errors.get('Descripcion')"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                </v-row>
                <v-data-table
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    disable-sort
                    disable-filtering
                    disable-pagination
                    hide-default-footer
                    mobile-breakpoint="0"
                >
                    <template v-slot:[`item.select`]="{ item }" >
                        <v-btn icon @click="selectItem(item)" title="Seleccionar">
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

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'PROCEDIMIENTOS - CPMS',
            loading: false,
            dialog: false,

            form: new Form({
                Codigo: null,
                Descripcion: null,
            }),

            headers: [
                { text: '', value: 'select' , width: 40 },
                { text: 'CPMS', value: 'CodigoCpm', width: 120 },
                { text: 'CPT', value: 'CodigoCpt', width: 120 },
                { text: 'Descripcio', value: 'Descripcion' },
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

        async getData() {
            try {
                this.loading = true
                // this.items = []
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get('/common/search/cpms', {params})
                this.items = data.data
                this.totalItems = data.meta.total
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
