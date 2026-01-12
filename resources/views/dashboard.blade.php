@extends('layouts.dashboard')

@section("content")
    <div class="row">

        <div class="col-12 pb-4">
            <h1 class="page-title">Информация о проекте</h1>
            <p>Если у вас появилась проблема\ошибка при использование таймера, то вы можете написать напрямую мне в тг или почту. Работа над сервисом продолжается и каждый день я улучшаю функционал.</p>
            <ul class="pt-2">
                <li>
                    - telegram: <a href="https://t.me/qpnull">@qpnull</a>
                </li>
                <li>
                    - email: <a href="mailto:tyloname@mail.ru">tyloname@mail.ru</a>
                </li>
            </ul>
        </div>

        <div class="col-12">
            <h2 class="page-title">Частые вопросы</h2>
            <div class="accordion dashboard-accordion" id="accordionFAQ">

                <div class="accordion-item">
                    <h2 class="accordion-header" id="accordionFAQ-headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordionFAQ-collapseOne" aria-expanded="false" aria-controls="accordionFAQ-collapseOne">
                        Как пригласить друга в таймер?
                        </button>
                    </h2>
                    <div id="accordionFAQ-collapseOne" class="accordion-collapse collapse" aria-labelledby="accordionFAQ-headingOne" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            <p>Вам необходимо через настройки тамера отправить инвайт на почту вашего друга.</p>
                            <p>Учтите, что 1 инват для 1 человека.</p>
                            <p class="fst-italic pt-2">*В некоторых случаях письмо с приглашением может не прийти. Тогда отправьте приглашение вручную из списка, который отображается в настройках таймера.</p>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="accordionFAQ-headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordionFAQ-collapseTwo" aria-expanded="false" aria-controls="accordionFAQ-collapseTwo">
                        Другу не приходит инвайт к таймеру?
                        </button>
                    </h2>
                    <div id="accordionFAQ-collapseTwo" class="accordion-collapse collapse" aria-labelledby="accordionFAQ-headingTwo" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            <p>Если письмо с инвайтом не приходит на почту, то вы можете вручную отправьте инвайт из списка, который отображается в настройках таймера.</p>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="accordionFAQ-headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordionFAQ-collapseThree" aria-expanded="false" aria-controls="accordionFAQ-collapseThree">
                        Сколько можно создавать таймеров?
                        </button>
                    </h2>
                    <div id="accordionFAQ-collapseThree" class="accordion-collapse collapse" aria-labelledby="accordionFAQ-headingThree" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            <p>Никаких ограничений нет. Вы можете создавать столько таймеров, сколько вам захочется.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection