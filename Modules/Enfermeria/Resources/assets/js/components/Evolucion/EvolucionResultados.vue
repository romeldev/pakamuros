<template>
    <v-card outlined>
        <v-card-text>
            <!-- filtro -->
            <v-row>
                <v-col cols="12" sm="6">
                     <v-autocomplete dense outlined
                        v-model="NocDominio"
                        :items="meta.NocDominios"
                        label="Dominio"
                        item-value="IdDominio"
                        item-text="Nombre"
                        hide-details="auto"
                        return-object
                        @change="() => {
                            NocClase = null
                            NocResultado = null
                        }"
                    ></v-autocomplete>
                </v-col>

                <v-col cols="12" sm="6">
                     <v-autocomplete dense outlined
                        v-model="NocClase"
                        :items="_clases"
                        label="Clase"
                        item-value="IdClase"
                        item-text="Nombre"
                        hide-details="auto"
                        return-object
                        @change="() => {
                            NocResultado = null
                        }"
                    ></v-autocomplete>
                </v-col>

                <v-col cols="12">
                     <v-autocomplete dense outlined
                        v-model="NocResultado"
                        :items="_resultados"
                        label="Resultado"
                        item-value="IdDiagnostico"
                        item-text="Nombre"
                        hide-details="auto"
                        return-object
                        append-outer-icon="mdi-plus"
                        @click:append-outer="addItem"
                    ></v-autocomplete>
                </v-col>
            </v-row>

            <!-- list -->
            <v-row>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                    >
                        <template v-slot:[`item.actions`]="{ item, index }">
                            <v-btn icon small @click="removeItem(item, index)">
                                <v-icon>mdi-close</v-icon>
                            </v-btn>
                        </template>                         
                    </v-data-table>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        meta: { type: Object },
        items: { type: Array, default: ()=> [] },
    },

    data() {
        return {
            NocDominio: null,
            NocClase: null,
            NocResultado: null,

            // items: [],

            headers: [
                { value: 'Dominio', text: 'Dominio' },
                { value: 'Clase', text: 'Clase' },
                { value: 'Resultado', text: 'Resultado' },
                { value: 'actions', text: '' },
            ]
        }
    },

    computed: {
        _clases() {
            return this.meta.NocClases.filter(clase => clase.IdDominio == this.NocDominio?.IdDominio)
        },

        _resultados() {
            return this.meta.NocResultados.filter(resultado => resultado.IdClase == this.NocClase?.IdClase)
        }
    },

    methods: {
        addItem() {
            if(this.NocResultado == null) {
                this.$toast('warning', 'Seleccione un resultado')
                return
            }

            const itemFound = this.items.find(item => item.IdResultado == this.NocResultado.IdResultado)
            if(itemFound){
                this.$toast('warning', 'El resultado ya existe')
                return
            }

            const Clase = this.meta.NocClases.find(clase => clase.IdClase == this.NocResultado.IdClase)

            const Dominio = this.meta.NocDominios.find(dominio => dominio.IdDominio == Clase.IdDominio)

            this.items.push({
                IdResultado: this.NocResultado.IdResultado,
                Resultado: this.NocResultado.Nombre,
                Clase: Clase?.Nombre,
                Dominio: Dominio?.Nombre,
            })
            this.$emit('update:items', this.items)

            // this.NocDominio = null
            // this.NocClase = null
            // this.NocResultado = null
        },

        removeItem(item, index) {
            this.items.splice(index, 1)
            this.$emit('update:items', this.items)
        }
    }
}
</script>

<style>

</style>
