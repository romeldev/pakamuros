<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left small>{{icon}}</v-icon>
            {{ title }}
            <v-btn x-small rounded class="primary ml-3" depressed @click="openBuscarSmi" v-if="!readonly">
                <v-icon small>mdi-plus</v-icon>&nbsp;Nueva
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
                height="300px"
            >
                <template v-slot:[`item.Resultado`]="{ item, index }" >
                    <select v-if="item.Codigo=='407'"
                        v-model="item.Resultado"
                        :disabled="readonly"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.Resultado`)
                        }"
                    >
                        <option value="0">NORMAL</option>
                        <option value="1">PATOLOGICO</option>
                    </select>

                    <!-- Consejeria nutricional -->
                    <select v-else-if="item.Codigo=='307'"
                        v-model="item.Resultado"
                        :disabled="readonly"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.Resultado`)
                        }"
                    >
                        <option value="1">SI</option>
                    </select>
                    <!--Consejeria integral-->
                    <select v-else-if="item.Codigo=='013'"
                        v-model="item.Resultado"
                        :disabled="readonly"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.Resultado`)
                        }"
                    >
                    <option value="1">SI</option>
                    </select>

                    <input v-else
                        v-model="item.Resultado"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.Resultado`)
                        }"
                        :readonly="readonly"
                    />


                </template>
                <template v-slot:[`item.Actions`]="{ item }" >
                    <v-btn small icon :disabled="readonly">
                        <v-icon color="error" @click="removeItem(item)" small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>

        <BuscarSmi ref="BuscarSmi" @click:select="handleBuscarSmi" :closeAfterSelect="false" />
    </v-card>
</template>

<script>
import { readonly } from 'vue'
import BuscarSmi from './BuscarSmi.vue'

export default {
    components: {
        BuscarSmi
    },
    props: {
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        form: { type: Object },
        formKey: { type: String },
        readonly: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-tools',
            title: 'ACTIVIDADES PREVENTIVAS',

            headers: [
                { text: 'Código', value: 'Codigo', align: 'center', width: 100 },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Resultado', value: 'Resultado', width: 200, align: 'center' },
                { text: 'Acciones', value: 'Actions', width: 60, align: 'center' },
            ],
        }
    },

    methods: {
        removeItem(item) {
            const index = this.items.findIndex(x => x.Codigo == item.Codigo)
            this.items.splice(index, 1)
        },

        openBuscarSmi() {
            this.$refs.BuscarSmi.open()
        },

        handleBuscarSmi(data) {
            const found = this.items.find(item => item.Codigo === data.Codigo)
            if(found) {
                this.$toast('warning', `La actividad ${found.Descripcion} ya esta agregada.`)
                return
            }
            this.items.push({
                Codigo: data.Codigo,
                Descripcion: data.Descripcion,
                Resultado: null,
            })
        },
    },
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        text-align-last:center !important;
        background-color: #D7D7D7 !important;

    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
