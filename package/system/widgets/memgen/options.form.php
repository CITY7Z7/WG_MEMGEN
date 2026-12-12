<?php


class formWidgetMemgenOptions extends cmsForm
{

    public function init()
    {

        return [

            [
                'type' => 'fieldset',
                'title' => LANG_OPTIONS,
                'childs' => [

                    new fieldString(
                        'options:memgen_container', [
                            'title' => 'Настройки',
                            'hint' => 'Настроить можно только во фронтенде!',

                        ]
                    )

                ]
            ]

        ];
    }

}
