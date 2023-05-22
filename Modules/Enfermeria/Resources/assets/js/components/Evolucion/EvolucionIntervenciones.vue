<template>
    <v-card outlined>
        <v-card-text>
            <!-- filtro -->
            <v-row>
                <v-col cols="12" sm="6">
                    <v-autocomplete dense outlined
                        v-model="NicCampo"
                        :items="meta.NicCampos"
                        label="Compo"
                        item-value="IdDominio"
                        item-text="Nombre"
                        hide-details="auto"
                        return-object
                        @change="() => {
                            NicClase = null
                            NicIntervencion = null
                        }"
                    ></v-autocomplete>
                </v-col>

                <v-col cols="12" sm="6">
                    <v-autocomplete dense outlined
                        v-model="NicClase"
                        :items="_clases"
                        label="Clase"
                        item-value="IdClase"
                        item-text="Nombre"
                        hide-details="auto"
                        return-object
                        @change="() => {
                            NicIntervencion = null
                        }"
                    ></v-autocomplete>
                </v-col>

                <v-col cols="12">
                    <v-autocomplete dense outlined
                        v-model="NicIntervencion"
                        :items="_intervenciones"
                        label="Resultado"
                        item-value="IdResultado"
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
            NicCampo: null,
            NicClase: null,
            NicIntervencion: null,

            // items: [],

            headers: [
                { value: 'Campo', text: 'Campo' },
                { value: 'Clase', text: 'Clase' },
                { value: 'Intervencion', text: 'Intervencion' },
                { value: 'actions', text: '' },
            ]
        }
    },


    computed: {
        _clases() {
            return this.meta.NicClases.filter(clase => clase.IdCampo == this.NicCampo?.IdCampo)
        },

        _intervenciones() {
            return this.meta.NicIntervenciones.filter(intervencion => intervencion.IdClase == this.NicClase?.IdClase)
        }
    },

    methods: {
        addItem() {
            if(this.NicIntervencion == null) {
                this.$toast('warning', 'Seleccione una intervencion')
                return
            }

            const itemFound = this.items.find(item => item.IdIntervencion == this.NicIntervencion.IdIntervencion)
            if(itemFound){
                this.$toast('warning', 'La intervencion ya existe')
                return
            }

            const Clase = this.meta.NicClases.find(clase => clase.IdClase == this.NicIntervencion.IdClase)

            const Campo = this.meta.NicCampos.find(campo => campo.IdCampo == Clase.IdCampo)

            this.items.push({
                IdIntervencion: this.NicIntervencion.IdIntervencion,
                Intervencion: this.NicIntervencion.Nombre,
                Clase: Clase?.Nombre,
                Campo: Campo?.Nombre,
            })
            this.$emit('update:items', this.items)

            // this.NicCampo = null
            // this.NicClase = null
            // this.NicIntervencion = null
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
