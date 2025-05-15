<template>
    <v-card class="mx-auto" outlined>
        <v-card-title class="white--text orange">
            FUAS DEL PAQUETE
        </v-card-title>

        <v-list class="py-0" dense v-if="!readonly">
            <v-card tile flat style="height: 50px;">
                <v-list-item style="height: 100%;">
                    <v-list-item-action>
                        <span>
                            <v-btn icon color="info"
                                v-if="selectAll"
                                @click="onRemoveAll()"
                            >
                                <v-icon>mdi-checkbox-marked</v-icon>
                            </v-btn>
                            <v-btn icon
                                @click="onAddAll()"
                                v-else
                            >
                                <v-icon>mdi-checkbox-blank-outline</v-icon>
                            </v-btn>
                        </span>

                    </v-list-item-action>

                    <v-list-item-content>
                        <v-list-item-title>SELECCIONADOS ({{ selected.length }})</v-list-item-title>
                    </v-list-item-content>

                    <v-list-item-action>
                        <v-btn icon @click="onDelete(selected)" v-if="selected.length > 0">
                            <v-icon color="error">
                                mdi-delete-outline
                            </v-icon>
                        </v-btn>
                    </v-list-item-action>
                </v-list-item>
            </v-card>
        </v-list>
        <v-divider class="my-0" v-if="!readonly"></v-divider>


        <v-virtual-scroll :items="items" :item-height="50" height="494">
            <template v-slot:default="{ item }">
                <v-card tile flat style="height: 50px;">
                    <v-list-item style="height: 100%;">
                        <v-list-item-action v-if="!readonly">
                            <span>
                                <v-btn icon color="info"
                                    v-if="selected.some(i => i.id === item.id)"
                                    @click="onRemoveOne(item)"
                                >
                                    <v-icon>mdi-checkbox-marked</v-icon>
                                </v-btn>
                                <v-btn icon
                                    @click="onAddOne(item)"
                                    v-else
                                >
                                    <v-icon>mdi-checkbox-blank-outline</v-icon>
                                </v-btn>
                            </span>
                        </v-list-item-action>
                        <v-list-item-content>
                            <v-list-item-title>
                                <span>{{`${item.lot} - ${item.cor}`}}</span>
                                <v-chip label x-small class="ml-3">{{ item.ser }}</v-chip>
                            </v-list-item-title>
                            <v-list-item-subtitle>
                                <span class="text-truncate text-caption">{{ item.pac }}</span>
                            </v-list-item-subtitle>
                        </v-list-item-content>

                        <v-list-item-action v-if="!readonly">
                            <v-btn icon @click="onDelete(item)">
                                <v-icon color="default">
                                    mdi-delete-outline
                                </v-icon>
                            </v-btn>
                        </v-list-item-action>
                    </v-list-item>
                </v-card>
            </template>
        </v-virtual-scroll>
        <v-divider class="my-0"></v-divider>
        <v-card-actions>
            <span class="text-caption">Total: {{ items.length }}</span>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    props: {
        items: {
            type: Array,
            default: () => []
        },

        readonly: {
            type: Boolean,
            default: false
        }
    },

    data() {
        return {
            selected: [],
            selectAll: false
        }
    },

    methods: {
        onDelete(fuas) {
            if (fuas && typeof fuas === "object" && !Array.isArray(fuas)) {
                fuas = [fuas];
            }

            const deleteIds = fuas.map(fua => fua.id);
            this.selected = this.selected.filter(item => !deleteIds.includes(item.id));

            this.$emit('onDelete', fuas);
            this.updateSelectAll();
        },

        onAddAll() {
            this.selected = [...this.items];
            this.updateSelectAll();
        },

        onRemoveAll() {
            this.selected = [];
            this.updateSelectAll();
        },


        onAddOne(fua) {
            this.selected.push(fua);
            this.updateSelectAll();
        },

        onRemoveOne(fua) {
            this.selected = this.selected.filter(item => item.id !== fua.id);
            this.updateSelectAll();
        },

        updateSelectAll() {
            this.selectAll =  this.items.length > 0 && this.selected.length === this.items.length;
        },
    },
}
</script>
