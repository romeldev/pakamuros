<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
            {{ items.length }}
        </v-card-subtitle>
        <v-card-text class="pa-0">

            <slot name="form">
                <!-- form crud here -->
            </slot>
            
            <v-divider class="ma-0"></v-divider>
            <v-simple-table dense>
                <template v-slot:default>
                    <thead>
                        <tr>
                            <th class="text-center pa-0" width="40" title="Ordenar">
                                <v-icon small>mdi-sort-ascending</v-icon>
                            </th>
                            <th class="text-center" width="40">
                                N°
                            </th>
                            <th class="text-left">
                                Descripcion
                            </th>
                            <th class="text-center" width="50">
                                
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, key) in items" :key="key">
                            <td class="text-center pa-0">
                                <div class="custom-btn-group">
                                    <div class="custom-btn" @click="moveItem('up', item)">
                                        <v-icon small>mdi-arrow-up-thin</v-icon>
                                    </div>
                                    <div class="custom-btn" @click="moveItem('down', item)">
                                        <v-icon small>mdi-arrow-down-thin</v-icon>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">{{ key+1 }}</td>
                            <td>
                                
                                <div>
                                    {{  item.Descripcion }}
                                </div>

                                <v-textarea dense outlined rows="1"
                                    auto-grow
                                    v-model="item.Descripcion"
                                    class="custom-textarea"
                                >
                                    {{ item.Descripcion }}
                                </v-textarea>
                            </td>
                            <td class="text-center pa-0" title="Quitar indicacion">
                                <v-btn icon x-small @click="onEdit(item)">
                                    <v-icon small>mdi-pencil-outline</v-icon>
                                </v-btn>
                                <v-btn icon x-small @click="onDelete(item)" tabindex="-1"
                                    :loading="deleting.includes(item.IdIndicacion)"
                                >
                                    <v-icon small>mdi-close</v-icon>
                                </v-btn>
                            </td>
                        </tr>
                    </tbody>
                </template>
            </v-simple-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        IdEvolucion: { type: Number },
        items: { type: Array },
    },

    data() {
        return {
            apiResource: '/emergencia/evolucion-indicaciones',
            icon: 'mdi-file-document-outline',
            title: 'INDICACIONES',
            // items: [],
            headers: [
                { text: 'Orden', value: 'Ordenar', align: 'center', width: '40px' },
                { text: 'N°', value: 'Index', align: 'center', width: '40px' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Actions', value: 'Actions' },
            ],


            deleting: [],



            IdIndicacionEdit: null,

        }
    },

    mounted() {
        this.clickCrud()
    },

    methods: {

        onEdit(item) {
            this.IdIndicacionEdit = item.IdIndicacion
        },

        clickCrud(action='create', item=null){
            if(action=='create'){
                item = {
                    IdEvolucion: this.IdEvolucion,
                }
            }
            this.$emit('click:crud',{action, item})
        },

        updateItem({action, item }){
            if(action=='create'){
                this.items.push(item)
                this.clickCrud()
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdIndicacion == item.IdIndicacion)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdIndicacion == item.IdIndicacion)
                this.items.splice(foundIndex, 1, item)
                this.clickCrud()
            }
        },

        handleClearForm() {
            this.clickCrud()
        },

        async onDelete(item) {
            try {
                this.deleting.push(item.IdIndicacion)
                const url = `${this.apiResource}/${item.IdIndicacion}`
                const {data} = await axios.delete(url)
                this.$toast('info', 'Indicación eliminada!')
                this.updateItem({ action: 'delete', item: item })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.deleting = this.deleting.filter(x => x != item.IdIndicacion)
            }
        },
    }
}
</script>

<style scoped>

.custom-btn-group {
    width: 100%;
    display: flex;
    height: 100%;
}

.custom-btn {
    flex: 1; 
    /* background-color: #f0f0f0; */
    /* border: 1px solid #ccc; */
    padding: 5px 0px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.custom-btn:hover {
    background-color: #e0e0e0; /* Color al pasar el ratón */
}


.custom-textarea .v-input__control {
  border-color: #42a5f5; /* Cambia este valor al color que prefieras */
}
.custom-textarea .v-input--outlined.v-input--is-focused .v-input__control {
  border-color: #1e88e5; /* Color del borde cuando el textarea está enfocado */
}

</style>
