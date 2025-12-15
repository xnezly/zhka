<h1>Фильтрация квартир</h1>

<form action="/apartments/filter" method="GET">
    <input type="text" name="building" placeholder="Строение" value="<?= $params['building'] ?? '' ?>">
    <input type="date" name="delivery_date" placeholder="Срок сдачи" value="<?= $params['delivery_date'] ?? '' ?>">
    <input type="number" name="rooms" placeholder="Количество комнат" value="<?= $params['rooms'] ?? '' ?>">
    <input type="number" name="floor" placeholder="Этаж" value="<?= $params['floor'] ?? '' ?>">
    <input type="number" name="price" placeholder="Цена" value="<?= $params['price'] ?? '' ?>">
    <button type="submit" class="oper">Фильтровать</button>
    <a href="/apartments">Сбросить фильтры</a>
</form>

<div class="apartment-container">
    <?php foreach ($apartments as $apartment): ?>
        <div class="apartment">
            <p><?= $apartment['id'] ?></p>
            <p>Количество комнат: <?= $apartment['rooms'] ?></p>
            <p>Этаж: <?= $apartment['floor'] ?></p>
            <p>Цена: <?= $apartment['price'] ?></p>
            <p>Строение: <?= $apartment['build_name'] ?></p>
        </div>
    <?php endforeach; ?>
</div>

<div id="map" style="width: 100%; height: 500px;"></div>

<script src="https://api-maps.yandex.ru/2.1/?apikey=ВАШ_API_КЛЮЧ&lang=ru_RU" type="text/javascript"></script>
<script type="text/javascript">
    ymaps.ready(function () {
        var map = new ymaps.Map('map', {
            center: [53.722543, 91.445765],
            zoom: 16,
            controls: ['zoomControl', 'typeSelector', 'fullscreenControl']
        });

        var placemark = new ymaps.Placemark([53.722543, 91.445765], {
            hintContent: 'ЖК, ул. Ленина',
            balloonContent: '<strong>Абакан</strong><br>ул. Ленина'
        }, {
            preset: 'islands#redIcon'
        });

        map.geoObjects.add(placemark);
    });
</script>
