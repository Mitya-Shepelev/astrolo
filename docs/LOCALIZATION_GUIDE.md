# Руководство по Локализации

## Настроенные языки

Проект поддерживает следующие языки:
- **Русский (ru)** - основной язык по умолчанию
- **Английский (en)** - резервный язык

## Структура файлов переводов

```
lang/
├── ru/
│   ├── common.php          # Общие фразы (кнопки, формы, статусы)
│   ├── astrology.php       # Астрологические термины
│   ├── auth.php           # Сообщения аутентификации
│   ├── passwords.php      # Сообщения для паролей
│   └── validation.php     # Сообщения валидации
└── en/
    ├── common.php
    ├── astrology.php
    ├── auth.php
    ├── passwords.php
    └── validation.php
```

## Использование переводов в Blade шаблонах

### Базовое использование

```blade
{{-- Простой перевод --}}
{{ __('common.home') }}
{{ __('common.save') }}

{{-- Перевод с параметрами --}}
{{ __('common.showing', ['count' => 10]) }}

{{-- Директива @lang --}}
@lang('astrology.daily_horoscope')

{{-- С выбором множественного числа --}}
{{ trans_choice('astrology.years_experience', 5) }}
```

### Примеры для различных секций

#### Навигация
```blade
<nav>
    <a href="/">{{ __('common.home') }}</a>
    <a href="/about">{{ __('common.about') }}</a>
    <a href="/contact">{{ __('common.contact') }}</a>
</nav>
```

#### Формы
```blade
<form>
    <label>{{ __('common.name') }}</label>
    <input type="text" name="name" placeholder="{{ __('common.name') }}">

    <label>{{ __('common.email') }}</label>
    <input type="email" name="email" placeholder="{{ __('common.email') }}">

    <button type="submit">{{ __('common.submit') }}</button>
</form>
```

#### Астрологический контент
```blade
<h1>{{ __('astrology.daily_horoscope') }}</h1>

<div class="zodiac-signs">
    <span>{{ __('astrology.aries') }}</span>
    <span>{{ __('astrology.taurus') }}</span>
    <span>{{ __('astrology.gemini') }}</span>
    <!-- и т.д. -->
</div>

<a href="/kundali">{{ __('astrology.kundali_matching') }}</a>
```

## Использование в Контроллерах

```php
// Простой перевод
$message = __('common.saved_successfully');

// С параметрами
$message = __('common.showing', ['count' => $total]);

// Возврат в JSON ответе
return response()->json([
    'message' => __('common.success'),
    'data' => $data
]);

// Flash сообщение
session()->flash('success', __('common.updated_successfully'));
```

## Добавление новых переводов

### 1. Добавить в файл переводов

**lang/ru/common.php:**
```php
return [
    // Добавьте новый ключ
    'my_new_key' => 'Мой новый перевод',
];
```

**lang/en/common.php:**
```php
return [
    // Добавьте такой же ключ
    'my_new_key' => 'My new translation',
];
```

### 2. Использовать в коде

```blade
{{ __('common.my_new_key') }}
```

## Переключение языка

### В URL

Laravel Localization настроен для работы с префиксами в URL:

- `https://example.com/` - русский (по умолчанию)
- `https://example.com/ru/about` - русский явно
- `https://example.com/en/about` - английский

### Программное переключение

```php
// В контроллере
App::setLocale('en');

// Получить текущий язык
$currentLocale = App::getLocale();

// Проверить язык
if (App::isLocale('ru')) {
    // Русский язык активен
}
```

### Переключатель языка в Blade

```blade
@php
$locales = LaravelLocalization::getSupportedLocales();
$currentLocale = LaravelLocalization::getCurrentLocale();
@endphp

<select onchange="window.location.href=this.value">
    @foreach($locales as $localeCode => $properties)
        <option value="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                {{ $currentLocale == $localeCode ? 'selected' : '' }}>
            {{ $properties['native'] }}
        </option>
    @endforeach
</select>
```

## Хелперы Laravel Localization

```blade
{{-- Получить локализованный URL --}}
{{ LaravelLocalization::getLocalizedURL('en') }}

{{-- Текущая локаль --}}
{{ LaravelLocalization::getCurrentLocale() }}

{{-- Локализованный маршрут --}}
{{ LaravelLocalization::localizeURL('/about') }}

{{-- Все поддерживаемые языки --}}
@foreach(LaravelLocalization::getSupportedLocales() as $code => $lang)
    <a href="{{ LaravelLocalization::getLocalizedURL($code) }}">
        {{ $lang['native'] }}
    </a>
@endforeach
```

## Валидация с переводами

Laravel автоматически использует переводы из `lang/ru/validation.php` для сообщений об ошибках.

### Кастомные сообщения

```php
$request->validate([
    'email' => 'required|email',
    'password' => 'required|min:8',
], [
    'email.required' => __('validation.required', ['attribute' => __('common.email')]),
    'password.min' => __('validation.min.string', ['attribute' => __('common.password'), 'min' => 8]),
]);
```

## API и переводы

Для API эндпоинтов, где не используется веб-интерфейс:

```php
// Передать язык через заголовок или параметр
$lang = $request->header('Accept-Language', 'ru');
App::setLocale($lang);

// Возвратить переведенное сообщение
return response()->json([
    'success' => true,
    'message' => __('common.saved_successfully')
]);
```

## Рекомендации

1. **Всегда используйте ключи переводов**, а не хардкод текста
2. **Создавайте логические группы** в файлах переводов
3. **Используйте понятные ключи**: `astrology.daily_horoscope` вместо `dh1`
4. **Синхронизируйте ключи** между языками (один ключ во всех языках)
5. **Тестируйте на обоих языках** перед релизом

## Очистка кэша

После изменения файлов переводов:

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

## Проверка отсутствующих переводов

Если перевод не найден, Laravel вернет ключ:

```blade
{{ __('nonexistent.key') }}
{{-- Вывод: nonexistent.key --}}
```

## Полезные команды

```bash
# Очистить кэш переводов
php artisan cache:clear

# Опубликовать конфигурацию локализации
php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
```
