<template>
    <v-row>
        <v-col cols="12">
            <v-data-table dense :headers="headerComputed" :items="records" :loading="loading" loading-text="Cargando..."
                @click:row="$emit('click:row', $event)" @dblclick:row="dblclick" class="elevation-1"
                :height="height ? height : 'auto'" disable-pagination :hide-default-footer="true" :sort-by="sortBy" :sort-desc="sortDesc">
                <template v-for="head in headerComputed" v-slot:[`item.${head.value}`]="{ item }">
                    <slot :name="head.value" :item="item">{{ item[head.value] }}</slot>

                </template>
            </v-data-table>
        </v-col>
        <v-col cols="2">
            <v-select v-model="pagination.per_page" :items="pagesOpts" outlined dense hide-details :disabled="loading"
                style="width: 8rem !important" label="Items por pagina" @change="handlePageSizeChange"></v-select>
        </v-col>
        <v-col cols="10">
            <v-pagination v-model="pagination.current_page" :length="pagination.last_page" :total-visible="5"
                :disabled="loading" @input="handlePageChange"></v-pagination>
        </v-col>
    </v-row>
</template>

<script>
// import qs from 'query-string';
export default {
    props: {
        apiResource: String,
        headers: {
            type: Array,
            required: false,
        },
        filters: {
            type: Object,
            required: false,
        },
        height: {
            type: String,
            required: false,
        },
        busy: {
            type: Boolean,
            default: false,
        },
        autoSearch: {
            type: Boolean,
            default: false,
        },
        sortBy:{
            type: String/Array,
            default: null,
        },
        sortDesc:{
            type: Boolean/Array,
            default: null,
        }
    },
    data: () => ({
        loading: false,
        records: [],
        pagination: { per_page: 15 },
        pagesOpts: [
            { text: 6, value: 6 },
            { text: 9, value: 9 },
            { text: 15, value: 15 },
            // { text: 'Todos', value: -1 },
        ]
    }),
    computed: {
        headerComputed() {
            if (this.headers?.length > 0) {
                return this.headers.map((header) => {
                    return {
                        text: header.text,
                        value: header.value,
                        align: header.align ? header.align : 'start',
                        sortable: header.sortable ? header.sortable : false,
                        filterable: header.filterable ? header.filterable : false,
                        width: header.width ? header.width : 'auto',
                    };
                });
            } else if (this.records.length > 0) {
                return Object.keys(this.records[0]).map((key) => {
                    return {
                        text: key,
                        value: key,
                        align: 'start',
                        sortable: false,
                        filterable: false,
                        width: 'auto',
                    };
                });
            } else {
                return [];
            }
        },
        filtersComp() {
            let temp = this.filters;
            if (temp?.constructor?.name === 'Form'){
                temp = temp.data();
            }
            // if (temp) {
            //     //convert array attributes to string
            //     Object.keys(temp).forEach((key) => {
            //         if (Array.isArray(temp[key])) {
            //             temp[key] = temp[key].join(',');
            //         }
            //     });
            // }

            return {
                ...temp,
                ...this.pagination,
            }
        }
    },
    watch: {
        loading(val) {
            this.$emit('update:busy', val);
        }
    },
    created() {
        if (this.autoSearch) {
            this.getRecords();
        }
    },
    methods: {
        handlePageChange(page) {
            this.pagination.current_page = page;
            this.getRecords();
        },
        handlePageSizeChange(size) {
            this.pagination.per_page = size;
            this.pagination.current_page = 1;
            this.getRecords();
        },
        getRecords() {
            this.loading = true;
            let apiResource = this.apiResource;
            axios
                .get(apiResource, {
                    params: this.filtersComp,
                })
                .then(({ data }) => {
                    this.records = data.data;
                    this.pagination = data.meta;
                })
                .catch((error) => {
                    this.$toast('error', error);
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        download() {
            //download csv
            this.loading = true;
            let apiResource = this.apiResource + '/download';
            axios
                .get(apiResource, {
                    params: this.filtersComp,
                    responseType: 'blob',
                })
                .then(({ data }) => {
                    const url = window.URL.createObjectURL(new Blob([data]));
                    const link = document.createElement('a');
                    link.href = url;
                    link.setAttribute('download', 'reporte.csv');
                    document.body.appendChild(link);
                    link.click();
                })
                .catch((error) => {
                    this.$toast('error', error);
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        dblclick(row) {
            this.$emit('dblclick:row', row);
        },
        deepUpdate(item) {
            //update item in records array in deep reactive way
            let index = this.records.find((record) => record.id === item.id);
            console.log(index);
            if (index >= 0) {
                this.$set(this.records, index, item);
                this.$forceUpdate();
            }
        },
    },

}
</script>

<style></style>
