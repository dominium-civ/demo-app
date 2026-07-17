@extends('core/acl::layouts.guest') //Indique que ce fichier hérite du layout 'guest' défini dans le package ACL de la plateforme

@section('content')
    @if ($showStart)
        {!! Form::open(Arr::except($formOptions, ['template'])) !!} //Création du formulaire avec les options spécifiées, en excluant l'option 'template'
    @endif

    @php
        do_action(BASE_ACTION_TOP_FORM_CONTENT_NOTIFICATION, request(), $form->getModel()); //Exécute une action personnalisée pour afficher des notifications en haut du formulaire, en passant la requête actuelle et le modèle du formulaire
    @endphp

    @if ($showFields && $form->hasMainFields()) //Vérifie si les champs doivent être affichés et si le formulaire contient des champs principaux
        <div class="{{ $form->getWrapperClass() }}"> //Crée un conteneur pour les champs du formulaire avec la classe CSS spécifiée par le formulaire
            {{ $form->getOpenWrapperFormColumns() }} //Ouvre les colonnes du formulaire en utilisant la méthode définie dans le formulaire

            @foreach ($fields as $key => $field)
                @if ($field->getName() ==  $form->getBreakFieldPoint())
                    @break

                @else
                    @unset($fields[$key])
                @endif

                @continue(in_array($field->getName(), $exclude))

                {!! $field->render() !!}
            @endforeach

            {{ $form->getCloseWrapperFormColumns() }} //Ferme les colonnes du formulaire en utilisant la méthode définie dans le formulaire
        </div>
    @endif

    @if ($showEnd)
        {!! Form::close() !!}
    @endif

    @yield('form_end')
@endsection

@if ($form->getValidatorClass())
    @if ($form->isUseInlineJs())
        {!! Assets::scriptToHtml('jquery') !!}
        {!! Assets::scriptToHtml('form-validation') !!}
        {!! $form->renderValidatorJs() !!}
    @else
        @push('footer')
            {!! $form->renderValidatorJs() !!}
        @endpush
    @endif
@endif
