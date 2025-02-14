<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

            <v-spacer></v-spacer>
            <v-row align="center" class="d-flex">
                <v-col cols="6" sm="7" class="d-flex justify-end align-center">
                    <v-switch dense class="v-custom-switch" label="SI/NO" hide-details="auto"
                     v-model="switchActivo" style="max-width: 200px;"></v-switch>
                </v-col>
                <v-col cols="6" sm="5">
                    <div style="width: 200px;">
                        <v-select dense outlined rounded :items="tiposDrenaje" placeholder="Buscar..."
                            hide-details="auto" append-icon="mdi-magnify" @change="handleBuscarServicio"
                            ref="selectTipoDrenaje" return-object  :disabled="!switchActivo"></v-select>
                    </div>
                </v-col>
            </v-row>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort disable-pagination
                hide-default-footer>
                <template v-slot:[`item.Cantidad`]="{ item, index }">
                    <input type="number" v-model="item.Cantidad" placeholder="cantidad" :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.Cantidad`)
                        }" :title="form.errors.get(`${formKey}.${index}.Cantidad`)" :disabled="readonly">
                </template>
                <template v-slot:[`item.Observacion`]="{ item, index }">
                    <textarea rows="1" v-model="item.Observacion" placeholder="observación" :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.Observacion`)
                        }" :title="form.errors.get(`${formKey}.${index}.Observacion`)" :disabled="readonly"></textarea>
                </template>
                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        title: {
            type: String,
            default: 'DRENAJES'
        },

        form: {
            type: Object,
            required: true
        },

        formKey: {
            type: String,
            required: true
        },

        tiposDrenaje: {
            type: Array,
            default: () => [],
        },

        readonly: {
            type: Boolean,
            default: false
        },
    },

    data() {
        return {
            switchActivo: false,  // Por defecto, el buscador estará desactivado
            headers: [
                { text: 'Drenaje', value: 'Descripcion' },
                { text: 'Cantidad', value: 'Cantidad', width: 100 },
                { text: 'Observacion', value: 'Observacion' },
                { text: '', value: 'actions', width: 30 }
            ],
        }
    },

    computed: {
        items() {
            return this.form[this.formKey]
        },
    },

    methods: {
        handleBuscarServicio(data) {
            this.addItem(data)
        },

        addItem(item) {
            const foundItem = this.items.find(i => i.IdTipoDrenaje === item.value)

            if(foundItem) {
                this.$toast('warning', `El drenaje ${item.text} ya ha sido agregado`)
                this.$refs.selectTipoDrenaje.reset()
                return
            }

            this.items.push({
                IdTipoDrenaje: item.value,
                Descripcion: item.text,
                Cantidad: item.value === 4 ? null : 1,
                Observacion: null,
            })
            this.$refs.selectTipoDrenaje.reset()
        },

        removeItem(item) {
            const index = this.items.findIndex(x => x.IdTipoDrenaje === item.IdTipoDrenaje)
            this.items.splice(index, 1)
        },
    }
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
