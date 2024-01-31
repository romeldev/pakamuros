<template>
    <v-row dense>
        <v-col cols="12">
            <v-data-table dense :headers="headerComputed" :items="records" :loading="loading" loading-text="Cargando..."
                @click:row="$emit('click:row', $event)" @dblclick:row="dblclick" class="elevation-0"
                :height="height ? height : 'auto'" disable-pagination :hide-default-footer="true" :sort-by="sortBy"
                :sort-desc="sortDesc">
                <template v-for="head in headerComputed" v-slot:[`item.${head.value}`]="{ item, index }">
                    <slot :name="head.value" :item="item" :index="index">{{ item[head.value] }}</slot>
                </template>
            </v-data-table>
        </v-col>
        <v-col cols="2">
            <v-select v-model="pagination.per_page" :items="pagesOpts" class="rm-inputline" dense hide-details
                :disabled="loading" style="width: 8rem !important" label="Items/Pagina"
                @change="handlePageSizeChange"></v-select>
        </v-col>
        <v-col cols="10">
            <v-pagination v-model="pagination.current_page" :length="pagination.last_page" :total-visible="5"
                :disabled="loading" @input="handlePageChange" dense></v-pagination>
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
        sortBy: {
            type: String / Array,
            default: null,
        },
        sortDesc: {
            type: Boolean / Array,
            default: null,
        },
        perPage: {
            type: Number,
            default: 15,
        },
        saveQuery: {
            type: Boolean,
            default: false,
        },
        loadQuery: {
            type: Boolean,
            default: false,
        },
    },
    data: () => ({
        loading: false,
        records: [],
        pagination: {
            per_page: 15,
            current_page: 1,
            page: 1,
        },
        pagesOpts: [
            { text: 6, value: 6 },
            { text: 9, value: 9 },
            { text: 15, value: 15 },
            { text: 50, value: 50 },
            { text: 100, value: 100 },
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
            if (temp?.originalData) {
                temp = temp.data();
            }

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

        if (this.perPage) {
            this.pagination.per_page = this.perPage;
        }
        this.addPerPageOption(this.perPage);
        if (this.loadQuery) {
            this.pagination = this.loadQueryFilter(this.pagination);
            if(isNaN(parseInt(this.pagination?.per_page))){
                this.pagination.per_page = 15;
            }
        }

        if (this.autoSearch) {
            this.getRecords(false);
        }
    },
    methods: {
        addPerPageOption(option) {
            //check if option already exists
            let exists = this.pagesOpts.find((x) => x.value == option);
            if (!exists) {
                this.pagesOpts.push({ text: option, value: option });
            }

        },
        handlePageChange(page) {
            this.pagination.page = page;
            this.pagination.current_page = page;
            this.getRecords(false);
        },
        handlePageSizeChange(size) {
            this.pagination.per_page = size;
            this.pagination.current_page = 1;
            this.getRecords();
        },
        getRecords(resetPage = true) {
            if (resetPage) this.pagination.current_page = 1;
            this.loading = true;
            let apiResource = this.apiResource;
            if (this.saveQuery) this.saveQueryFilter(this.filtersComp);
            let params = this.filtersComp.depureEmpty();
            axios
                .get(apiResource, {
                    params: params,
                })
                .then(({ data }) => {
                    this.records = data.data;
                    if (data?.data?.length === 1) {
                        this.$emit('handleItem', data.data[0])
                    }
                    if (data.hasOwnProperty('meta')) {
                        let per_page = isNaN(parseInt(data.meta.per_page)) ? 15 : parseInt(data.meta.per_page);
                        delete data.meta.path;
                        this.pagination = data.meta;
                        this.pagination.per_page = per_page;
                    } else {
                        let per_page = isNaN(parseInt(data.per_page)) ? 15 : parseInt(data.per_page);
                        let meta = {
                            current_page: data.current_page,
                            from: data.from,
                            last_page: data.last_page,
                            per_page: per_page,
                            to: data.to,
                            total: data.total,
                        };
                        this.pagination = meta;
                    }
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
        dblclick(target, { item }) {
            this.$emit('dblclick:row', item);
        },
        clear() {
            this.records = [];
            this.pagination = { per_page: 15 };
            if (this.perPage) {
                this.pagination.per_page = this.perPage;
            }
        },
        replaceRecords(records){
            this.records = records;
        },
    },

}
</script>

<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}
</style>
