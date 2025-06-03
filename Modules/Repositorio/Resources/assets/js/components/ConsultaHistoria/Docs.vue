<template>
    <div :style="`overflow-x: auto; white-space: nowrap; height: ${height}px;`">
        <v-list class="py-0 ">
            <v-list-item-group v-model="_internalModel" color="#26AEC6">
                <v-list-item
                    v-for="(item, key) in items"
                    :key="key"
                    :value="item"
                >
                    <v-list-item-content>
                        <v-list-item-title>
                            <div v-if="item.period_end">
                                {{ $moment(item.period_end).format("DD/MM/YYYY") }}
                            </div>
                            <div v-else-if="item.period_start">
                                solo inicio
                                {{ $moment(item.period_start).format("DD/MM/YYYY") }}
                            </div>
                        </v-list-item-title>
                        <v-list-item-subtitle>
                            {{ item.service_name }}
                        </v-list-item-subtitle>
                        <v-list-item-subtitle class="text-caption">
                            {{ item.custodian_name }}
                        </v-list-item-subtitle>
                    </v-list-item-content>
                </v-list-item>

            </v-list-item-group>

            <div style="height: 4px">
                <v-progress-linear
                    indeterminate
                    color="repositorio"
                    v-if="loading"
                ></v-progress-linear>
            </div>

            <v-btn
                v-if="hasMore"
                block
                text
                tile
                :loading="loading"
                @click="onMore"
                color="repositorio"
                dark
            >Cargar mas</v-btn>
        </v-list>
    </div>
</template>

<script>
export default {

    props: {
        items: {
            type: Array,
            default: () => [],
        },
        hasMore: {
            type: Boolean,
            default: false,
        },
        loading: {
            type: Boolean,
            default: false,
        },
        height: {
            type: Number,
        },

        // v-model
        model: {
            type: Object,
        }
    },


    computed: {
        _internalModel: {
            get() {
                return this.model;
            },
            set(value) {

                this.$emit("input", value);
            }
        }
    },

    methods: {
        onMore() {
            this.$emit("click:more");
        },
    }

};
</script>

<style>
</style>
