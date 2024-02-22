<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <VueIcon :icon="icon"></VueIcon>
            <!-- <v-icon left>{{ icon }}</v-icon> -->
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
            <!-- Evo: {{IdEvolucion}} -->

            <v-btn x-small color="primary" rounded @click="$emit('click:crud', 'create')"
                v-if="$can(permissions, 'Agregar')">
                <v-icon left>mdi-cloud-upload-outline</v-icon>
                Nuevo
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0" v-if="items.length">
            <v-data-table dense :headers="headers" :items="itemsCmp" item-key="id" disable-sort disable-filtering
                disable-pagination hide-default-footer :loading="loading" show-expand single-expand>
                <template #item.data-table-expand="{ item, expand, isExpanded }">
                    <td v-if="item.Childs.length > 0" class="text-start">
                        <v-btn icon @click="expand(!isExpanded)" class="v-data-table__expand-icon"
                            :class="{ 'v-data-table__expand-icon--active': isExpanded }">
                            <v-icon>mdi-chevron-down</v-icon>
                        </v-btn>
                    </td>
                </template>
                <template v-slot:expanded-item="{ item }">
                    <td v-if="item.Childs.length > 0" :colspan="headers.length + 1" class="px-0">
                        <v-list dense>
                            <template v-for="(child) in item.Childs">
                                <v-list-item :key="child.id">
                                    <v-list-item-content>
                                        <v-list-item-title>
                                            {{ child.Nombre }}
                                        </v-list-item-title>
                                        <v-list-item-subtitle>
                                            {{ child.Fecha | moment('DD-MM-YYYY HH:mm') }}
                                        </v-list-item-subtitle>
                                    </v-list-item-content>
                                    <v-list-item-action>
                                        <v-menu offset-y>
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn icon small v-bind="attrs" v-on="on">
                                                    <v-icon small>mdi-cog</v-icon>
                                                </v-btn>
                                            </template>
                                            <v-list>
                                                <slot name="actions" :item="child" :index="index">
                                                    <v-list-item @click="show(child)" v-if="$can(permissions, 'Consultar')">
                                                        <v-list-item-title>
                                                            <v-icon left>mdi-eye</v-icon>
                                                            Ver
                                                        </v-list-item-title>
                                                    </v-list-item>
                                                    <v-list-item @click="clickCrud('delete', child, index)"
                                                        v-if="$can(permissions, 'Eliminar')">
                                                        <v-list-item-title class="error--text">
                                                            <v-icon left color="error">mdi-delete</v-icon>
                                                            Eliminar
                                                        </v-list-item-title>
                                                    </v-list-item>
                                                </slot>
                                            </v-list>
                                        </v-menu>
                                    </v-list-item-action>
                                </v-list-item>
                            </template>
                        </v-list>
                    </td>
                </template>
                <template v-slot:[`item.Fecha`]="{ item }">
                    {{ item.Fecha | moment('DD-MM-YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }">
                    <v-chip x-small outlined :color="item.EstadoColor">{{ item.Estado }}</v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-menu offset-y v-if="item.Childs.length === 0">
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list>
                            <slot name="actions" :item="item" :index="index">
                                <v-list-item @click="show(item)" v-if="$can(permissions, 'Consultar')">
                                    <v-list-item-title>
                                        <v-icon left>mdi-eye</v-icon>
                                        Ver
                                    </v-list-item-title>
                                </v-list-item>
                                <v-list-item @click="clickCrud('delete', item, index)" v-if="$can(permissions, 'Eliminar')">
                                    <v-list-item-title class="error--text">
                                        <v-icon left color="error">mdi-delete</v-icon>
                                        Eliminar
                                    </v-list-item-title>
                                </v-list-item>
                            </slot>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
            <PDFDialog ref="pdfView"></PDFDialog>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        permissions: { type: String, required: true },
        loading: { type: Boolean, default: false },
        items: { type: Array, default: () => [] },
        title: { type: String, required: true },
        icon: { type: String, required: true },
        idCuenta: { type: String / Number, required: false },
        idPuntoCarga: { type: String / Number, required: false }
    },
    data: () => ({
        apiResource: '/common/atencion-file',
        headers: [
            { text: 'Nombre', value: 'Nombre' },
            { text: 'Fecha Carga', value: 'Fecha', width: 200, align: 'center' },
            { text: '', value: 'actions', width: 50, align: 'center' },
        ],
    }),
    computed: {
        itemsCmp() {
            //group by Grupo
            let temp = [...this.items];
            let grouped = temp.groupBy('Grupo');
            let newTemp = new Array();
            let i = 0;
            for (const key in grouped) {
                if (key == 'S/N') {
                    let sinGrupo = grouped['S/N'];
                    newTemp = [...newTemp, ...sinGrupo];
                } else {
                    let grupo = { id: `'S/N'${i}`, Nombre: key, Fecha: null, Childs: grouped[key] };
                    newTemp.push(grupo);
                    i++;
                }
            }
            // if (grouped['S/N']) {
            //     let sinGrupo = grouped['S/N'];
            //     grouped = { ...grouped, ...sinGrupo };
            //     delete grouped['S/N'];
            // }
            console.log('test', grouped, typeof grouped);
            return newTemp;
        }
    },
    methods: {
        async getData() {
            try {
                this.loading = true
                const params = {
                    IdCuenta: this.idCuenta,
                    IdPuntoCarga: this.idPuntoCarga,
                }
                const { data } = await axios.get(`${this.apiResource}`, { params })
                this.items = data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
        show(item) {
            let url = `${this.apiResource}/${item.id}`
            this.$refs.pdfView.openForm(url)
        },
        async clickCrud(event, item, index) {
            try {
                this.loading = true
                const { data } = await axios.delete(`${this.apiResource}/${item.id}`);
                this.$emit("submited");
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    },
}
</script>

<style></style>
