<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { echo } from '../bootstrap.js';

const article = ref(null);

onMounted(() => {
    echo?.channel('articles').listen('NewArticleEvent', (event) => {
        article.value = event.article;
    });
});

onUnmounted(() => {
    echo?.leave('articles');
});
</script>

<template>
    <div class="article-notifications" aria-live="polite">
        <aside v-if="article" class="article-notification">
            <p>
                Опубликована новая статья
                <strong><a :href="article.url">{{ article.name }}</a></strong>
            </p>
            <button type="button" class="btn btn--secondary" @click="article = null">Закрыть</button>
        </aside>
    </div>
</template>

<style scoped>
.article-notifications {
    position: fixed;
    z-index: 20;
    bottom: 1rem;
    right: 1rem;
    width: min(24rem, calc(100% - 2rem));
}

.article-notification {
    padding: 1rem;
    background: #fff;
    border: 1px solid #d1d5db;
    border-radius: .5rem;
    box-shadow: 0 .25rem 1rem #11182726;
    overflow-wrap: anywhere;
}

.article-notification p {
    margin: 0 0 .75rem;
}
</style>
