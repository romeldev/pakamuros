<template>

    <div>

        <pre>
            {{ {
                search, searchTmp
            } }}
        </pre>
        <v-autocomplete 
            ref="autocomplete"
            :label="label"
            @input="handleInput($event)"
            :items="items"
            :value="value"

            :dense="dense"
            :outlined="outlined"
            :hide-details="hideDetails"
            :error="error"
            :error-messages="errorMessages"
            :return-object="returnObject"

            :readonly="readonly"

            :loading="loading"
    
            :search-input.sync="search"
            @keyup.enter="onKeyupEnter"

            :item-value="itemValue"
            :item-text="itemText"
        >
            <template #append>
                <v-icon>mdi-magnify</v-icon>
            </template>
    
            <template v-slot:item="data">
           
                  <v-list-item-avatar>
                    <img src="https://cdn.vuetifyjs.com/images/lists/1.jpg">
                  </v-list-item-avatar>
                  <v-list-item-content>
                    <v-list-item-title>{{ data.item.Descripcion }}</v-list-item-title>
                    <v-list-item-subtitle>CIE10: {{  data.item.Codigo }}</v-list-item-subtitle>
                  </v-list-item-content>
            </template>
    
            <template #append-item>
                <v-pagination class="mx-auto" dense
                    v-model="page"
                    :length="pageCount"
                    total-visible="7"
                    @input="getData(false)"
                ></v-pagination>
            </template>
        </v-autocomplete>
    </div>
</template>

<script>
export default {
    props: {
        value: { type: undefined },
        label: { type: String },
        error: { type: Boolean },
        errorMessages: { type: Array },
        returnObject: { type: Boolean },
        readonly: { type: Boolean },
        dense: { type: Boolean },
        outlined: { type: Boolean },
        hideDetails: { type: undefined, default: 'auto' },

        itemValue: { type: undefined, default: 'value' },
        itemText: { type: undefined, default: 'text' },
    },

    data() {
        return {
            apiResource: '/common/select/diagnosticos',
            loading: null,
            items: [],
            timer: null,
            page: 0,
            pageCount: 0,

            search: null,
            searchTmp: "",
        }
    },

    methods: {
        handleInput(e) {
            this.$emit('input', e)
        },

        onKeyupEnter(e) {
            const found = this.items.find(x => {
                if( typeof this.itemText==='function' ){
                    return this.itemText(x) == this.search
                }else {
                    return x[this.itemText] == this.search
                }
            })
            if(found) {
                return 
            }

            this.search = this.search===null? '': this.search.trim()

            if(this.search.length===0) {
                return
            }

            this.getData()
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1

            this.searchTmp = this.search
            try {
                this.items = []
                this.pageCount = 0
                this.loading = true
                const params = {
                    search: this.searchTmp,
                    page: this.page,
                }
                const {data} = await axios.get(this.apiResource, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar datos')
            } finally {
                this.loading = false
            }
        },

        async findAndSelect(firstBy=null, firstText=null) {
            try {
                this.items = []
                this.loading = true
                const params = {
                    firstBy: firstBy===null? this.itemValue: firstBy,
                    firstText: firstText===null? this.value: firstText,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})

                if(data.data.length==1) {
                    this.items = data.data
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar y seleccionar el diagnóstico')
            } finally {
                this.loading = false
            }
        },

    }
}
</script>

<style>

</style>
