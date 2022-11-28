<template>
    <v-card width="300" class="mx-auto">
        <v-card-title>
            {{ presion }}
        </v-card-title>
        <v-card-text>
            <!-- <v-text-field
                label="Presion"
                v-model="presion"
            ></v-text-field> -->

            <v-text-field-simplemask
                v-model="presion"
                label="Presion"
                v-bind:properties="{
                    readonly: false,
                    outlined: true,
                    error: true
                }"
                v-bind:options="{
                    humanMask: '###/###',
                    machineMask: '######',
                    empty: null,
                    applyAfter: false,
                    alphanumeric: true,
                    lowerCase: false,
                }"
            />

        </v-card-text>
    </v-card>
</template>

<script>
import SimpleMask from "@/components/common/SimpleMask.vue";

export default {
    components: {
        "v-text-field-simplemask": SimpleMask,
    },
    data: () => ({
        presion: '12080', // 1.23 or "1.23" or "" or null
        label: "Simple Mask",
    }),
}
</script>

<style>

</style>