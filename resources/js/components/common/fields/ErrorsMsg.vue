<template>
    <div v-if="errors" class="v-messages error--text">
        <template v-if="Array.isArray(errors)">
            <div v-for="(row, key) in errors" :key="key">
                <div class="v-messages__wrappers">
                    <div class="v-v-messages__messages">
                        *{{ row }}
                    </div>
                </div>
            </div>
        </template>
        <template v-else>
            <div class="v-messages__wrappers">
                <div class="v-v-messages__messages">
                    *{{ errors }}
                </div>
            </div>
        </template>
    </div>
</template>

<script>
export default {
    props: {
        errors: { type: String / Array }
    },
}
</script>

<style></style>
