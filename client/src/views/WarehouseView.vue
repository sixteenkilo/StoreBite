<template>
  <div class="warehouse-view">
    <div>
      <p class="section-label">Раздел</p>
      <h2>Склад</h2>
      <p class="section-description">
        Здесь будет список товаров, остатков, единиц измерения и действий по складу.
      </p>
    </div>
  </div>
</template>

<style scoped>
.warehouse-view {
  display: grid;
  gap: 20px;
}

.section-label {
  margin: 0 0 6px;
  color: #6b7280;
  font-size: 0.8rem;
  font-weight: 700;
  text-transform: uppercase;
}

.warehouse-view h2 {
  margin: 0;
  color: #111827;
  font-size: 1.5rem;
  line-height: 1.2;
}

.section-description {
  max-width: 620px;
  margin: 10px 0 0;
  color: #4b5563;
  line-height: 1.6;
}
</style>
