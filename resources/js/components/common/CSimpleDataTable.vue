<template>
    <div class="row" style="border-bottom: 1px solid black;">
        <div class="col-12" >
            <v-data-table dense :headers="headerComputed" :items="records" :loading="loading_submit"
                loading-text="Cargando..." @click:row="$emit('click:row', $event)" @dblclick:row="dblclick"
                class="elevation-0" :height="height ? height : 'auto'" disable-pagination :hide-default-footer="true">
                <template v-for="head in headerComputed" v-slot:[`item.${head.value}`]="{ item }">
                    <slot :name="head.value" :item="item">{{ item[head.value] }}</slot>
                </template>
            </v-data-table>
        </div>
        <div class="col-md-2">
            <v-select v-model="pagination.per_page" :items="[
                { text: 5, value: 5 },
                { text: 10, value: 10 },
                { text: 20, value: 20 },
                { text: 'Todos', value: -1 },
            ]" outlined dense hide-details :disabled="loading_submit" style="width: 8rem !important"
                label="Items por página" @change="handlePageSizeChange"></v-select>
        </div>
        <div class="col-md-10">
            <v-pagination :disabled="loading_submit" @current-change="getRecords" @input="handlePageChange"
                v-model="pagination.current_page" :length="pagination.last_page" total-visible="7"></v-pagination>
        </div>
    </div>
</template>
<style>
.font-custom {
    font-size: 15px !important;
}
</style>
<script>
export default {
    props: {
        apiResource: String,
        alterApiResource: String,
        donwload: { type: Boolean, default: false },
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
    },
    data() {
        return {
            loading_submit: false,
            records: [],
            pagination: { per_page: 10 },
        };
    },
    computed: {
        showDownload: {
            get() {
                return this.donwload;
            },
            set(val) {
                this.$emit("update:donwload", val);
            },
        },
        headerComputed() {
            if (this.headers && this.headers.length > 0) {
                return this.headers.map((item) => {
                    return {
                        text: item.text,
                        value: item.value,
                        align: item.align ? item.align : "start",
                        sortable: item.sortable ? item.sortable : false,
                    };
                });
            } else if (this.records.length > 0) {
                let key = Object.keys(this.records[0]);
                return key.map((item) => {
                    return {
                        text: item,
                        value: item,
                        align: "start",
                        sortable: false,
                    };
                });
            }
            return [];
        },
    },
    created() { },
    async mounted() {
        await this.getRecordsByFilter();
    },
    methods: {
        dblclick(event, { item }) {
            this.$emit('dblclick:row', item)
        },
        async handlePageChange(value) {
            this.page = value;
            await this.getRecordsByFilter();
        },
        async handlePageSizeChange(size) {
            this.pagination.per_page = size;
            this.pagination.current_page = 1;
            await this.getRecordsByFilter();
        },
        async getRecordsByFilter(newSearch = false) {
            if (newSearch) {
                this.pagination.current_page = 1;
            }
            this.loading_submit = true;
            await this.getRecords();
            this.loading_submit = false;
        },
        getRecords() {
            let url = `/${this.apiResource}/records?`;
            if (this.alterApiResource) {
                url = `${this.alterApiResource}?`;
            }
            return new Form()
                .get(`${url}${this.getQueryParameters()}`)
                .then(({ data }) => {
                    this.records = data.data;
                    if (data.meta) {
                        this.pagination = data.meta;
                        this.pagination.per_page = parseInt(data.meta.per_page);
                    } else {
                        this.pagination = data;
                        this.pagination.per_page = parseInt(data.per_page);
                    }
                    this.showDownload = data.data.length > 0;
                }).catch((error) => {
                    this.$store.dispatch('SHOW_ERROR', error)
                }).finally(() => {
                    this.loading_submit = false;
                });
        },
        getQueryParameters() {
            return QueryString.stringify({
                page: this.pagination.current_page,
                per_page: this.pagination.per_page,
                ...this.filters,
            });
        },
    },
};
</script>
