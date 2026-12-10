<script setup lang="ts">
import { questAssets } from '@/lib/museum-quest';
import type { ChamberProgress } from '@/types';

defineProps<{ progress: ChamberProgress }>();
</script>

<template>
    <div class="absolute top-[32px] left-[1510px] h-[105px] w-[341px]">
        <img
            :src="questAssets.progressHud"
            alt=""
            class="pointer-events-none absolute inset-y-0 left-0 h-[105px] w-[330px] object-contain"
        />
        <p
            class="absolute top-[40px] left-[71px] w-[270px] text-center text-[21px] font-semibold text-quest-mist"
        >
            {{ progress.current }} OF {{ progress.total }} CHAMBERS
        </p>
    </div>
</template>
