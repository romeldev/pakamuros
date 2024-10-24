<template>
    <v-dialog v-model="dialog" width="30rem" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="form.busy">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-skeleton-loader v-if="form.busy" type="list-item-three-line" :loading="form.busy" />
                <v-list v-else dense class="pa-0">
                    <v-list-item-group active-class="primary lighten-4">
                        <template v-for="(item, k) in items">
                            <v-subheader :key="`sh-${k}`">
                                <v-chip label outlined x-small>
                                    <span>{{ item.IdReceta }}</span>
                                </v-chip>
                                <span class="ml-2">{{ item.Servicio }}</span>
                                <v-spacer />
                                <span>{{ item.Fecha }}</span>
                            </v-subheader>
                            <v-divider :key="`divider-${k}`" class="ma-0"></v-divider>
                            <v-list-item v-for="(row, i) in item.Detalles" :key="`card-${i}-${k}`" @click="clickItem(row)">
                                <v-list-item-content>
                                    <v-list-item-title>
                                        <div class="text-wrap" width="30rem">
                                            {{ row.Nombre }}
                                        </div>
                                        <v-spacer />
                                        <v-chip label outlined x-small>
                                            <span>{{ row.Cantidad }} {{ row.UnidadMedida }}</span>
                                        </v-chip>
                                    </v-list-item-title>
                                    <v-list-item-subtitle>
                                        <div class="text-wrap" width="30rem">
                                            {{ row.Indicacion }}
                                        </div>
                                    </v-list-item-subtitle>
                                </v-list-item-content>
                            </v-list-item>
                            <v-divider :key="`divider2-${k}`" class="ma-0"></v-divider>
                        </template>
                    </v-list-item-group>
                </v-list>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        icon: 'mdi-table',
        title: 'RECETAS-MEDICAMENTOS',
        dialog: false,
        items: new Array(),
        form: new Form({
            IdAtencion: null,
        }),
    }),
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
            this.items = new Array();
        },
        async open(idAtencion) {
            this.dialog = true;
            this.form.IdAtencion = idAtencion;
            this.fetchMeta();
        },
        close() {
            this.clear();
            this.dialog = false;
        },
        async fetchMeta() {
            try {
                this.form.busy = true;
                let { data } = await this.$fetchCommon('/enfermeria/common', 'getMetaKardexRecetas', this.form.data());
                this.items = data;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },
        clickItem(row) {
            this.$emit('click:item', row);
            this.close();
        },
    },
}
</script>

<style></style>
