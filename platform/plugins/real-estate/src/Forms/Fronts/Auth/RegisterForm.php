<?php

namespace Botble\RealEstate\Forms\Fronts\Auth;

use Botble\Base\Facades\Html;
use Botble\Base\Forms\FieldOptions\CheckboxFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\Fields\EmailField;
use Botble\Base\Forms\Fields\HtmlField;
use Botble\Base\Forms\Fields\OnOffCheckboxField;
use Botble\Base\Forms\Fields\PasswordField;
use Botble\Base\Forms\Fields\PhoneNumberField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\RealEstate\Forms\Fronts\Auth\FieldOptions\EmailFieldOption;
use Botble\RealEstate\Http\Requests\Fronts\Auth\RegisterRequest;
use Botble\RealEstate\Models\Account;

class RegisterForm extends AuthForm
{
    public function setup(): void
    {
        parent::setup();

        $countries = [
            '' => __('-- Choisir --'),
            'af' => 'Afghanistan', 'za' => 'Afrique du Sud', 'al' => 'Albanie', 'dz' => 'Algerie',
            'de' => 'Allemagne', 'ad' => 'Andorre', 'ao' => 'Angola', 'sa' => 'Arabie Saoudite',
            'ar' => 'Argentine', 'am' => 'Armenie', 'au' => 'Australie', 'at' => 'Autriche',
            'az' => 'Azerbaidjan', 'be' => 'Belgique', 'bj' => 'Benin', 'bt' => 'Bhoutan',
            'by' => 'Bielorussie', 'bo' => 'Bolivie', 'ba' => 'Bosnie-Herzegovine', 'bw' => 'Botswana',
            'br' => 'Bresil', 'bn' => 'Brunei', 'bg' => 'Bulgarie', 'bf' => 'Burkina Faso',
            'bi' => 'Burundi', 'kh' => 'Cambodge', 'cm' => 'Cameroun', 'ca' => 'Canada',
            'cv' => 'Cap-Vert', 'cl' => 'Chili', 'cn' => 'Chine', 'cy' => 'Chypre',
            'co' => 'Colombie', 'cg' => 'Congo', 'cd' => 'Congo (RDC)', 'kr' => 'Coree du Sud',
            'cr' => 'Costa Rica', 'ci' => "Cote d'Ivoire", 'hr' => 'Croatie', 'cu' => 'Cuba',
            'dk' => 'Danemark', 'dj' => 'Djibouti', 'eg' => 'Egypte', 'ae' => 'Emirats Arabes Unis',
            'ec' => 'Equateur', 'es' => 'Espagne', 'ee' => 'Estonie', 'us' => 'Etats-Unis',
            'et' => 'Ethiopie', 'fj' => 'Fidji', 'fi' => 'Finlande', 'fr' => 'France',
            'ga' => 'Gabon', 'gm' => 'Gambie', 'ge' => 'Georgie', 'gh' => 'Ghana',
            'gr' => 'Grece', 'gt' => 'Guatemala', 'gn' => 'Guinee', 'ht' => 'Haiti',
            'hn' => 'Honduras', 'hu' => 'Hongrie', 'in' => 'Inde', 'id' => 'Indonesie',
            'iq' => 'Irak', 'ir' => 'Iran', 'ie' => 'Irlande', 'is' => 'Islande',
            'il' => 'Israel', 'it' => 'Italie', 'jm' => 'Jamaique', 'jp' => 'Japon',
            'jo' => 'Jordanie', 'kz' => 'Kazakhstan', 'ke' => 'Kenya', 'kw' => 'Koweit',
            'la' => 'Laos', 'lv' => 'Lettonie', 'lb' => 'Liban', 'ly' => 'Libye',
            'lt' => 'Lituanie', 'lu' => 'Luxembourg', 'mk' => 'Macedoine du Nord', 'mg' => 'Madagascar',
            'my' => 'Malaisie', 'mw' => 'Malawi', 'mv' => 'Maldives', 'ml' => 'Mali',
            'mt' => 'Malte', 'ma' => 'Maroc', 'mu' => 'Maurice', 'mr' => 'Mauritanie',
            'mx' => 'Mexique', 'md' => 'Moldavie', 'mc' => 'Monaco', 'mn' => 'Mongolie',
            'me' => 'Montenegro', 'mz' => 'Mozambique', 'na' => 'Namibie', 'np' => 'Nepal',
            'ni' => 'Nicaragua', 'ne' => 'Niger', 'ng' => 'Nigeria', 'no' => 'Norvege',
            'nz' => 'Nouvelle-Zelande', 'om' => 'Oman', 'ug' => 'Ouganda', 'uz' => 'Ouzbekistan',
            'pk' => 'Pakistan', 'pa' => 'Panama', 'py' => 'Paraguay', 'nl' => 'Pays-Bas',
            'pe' => 'Perou', 'ph' => 'Philippines', 'pl' => 'Pologne', 'pt' => 'Portugal',
            'qa' => 'Qatar', 'ro' => 'Roumanie', 'gb' => 'Royaume-Uni', 'ru' => 'Russie',
            'rw' => 'Rwanda', 'sn' => 'Senegal', 'rs' => 'Serbie', 'sg' => 'Singapour',
            'sk' => 'Slovaquie', 'si' => 'Slovenie', 'so' => 'Somalie', 'sd' => 'Soudan',
            'lk' => 'Sri Lanka', 'se' => 'Suede', 'ch' => 'Suisse', 'sr' => 'Suriname',
            'tj' => 'Tadjikistan', 'tz' => 'Tanzanie', 'td' => 'Tchad', 'cz' => 'Tchequie',
            'th' => 'Thailande', 'tg' => 'Togo', 'tt' => 'Trinite-et-Tobago', 'tn' => 'Tunisie',
            'tm' => 'Turkmenistan', 'tr' => 'Turquie', 'ua' => 'Ukraine', 'uy' => 'Uruguay',
            've' => 'Venezuela', 'vn' => 'Vietnam', 'ye' => 'Yemen', 'zm' => 'Zambie', 'zw' => 'Zimbabwe',
        ];

        $this
            ->setUrl(route('public.account.register.post'))
            ->setValidatorClass(RegisterRequest::class)
            ->icon('ti ti-user-plus')
            ->heading(trans('plugins/real-estate::account.register_heading'))
            ->description(trans('plugins/real-estate::account.register_description'))
            ->when(
                theme_option('register_background'),
                fn (AuthForm $form, string $background) => $form->banner($background)
            )
            // ============ ETAPE 1 ============
            ->add('step1_start', HtmlField::class, ['html' => '<div id="step1">'])
            ->add('account_type', SelectField::class, SelectFieldOption::make()
                ->label(__('Type de compte'))
                ->choices(['' => __('-- Choisir --'), 'individual' => __('Particulier'), 'company' => __('Entreprise')])
                ->required()->addAttribute('id', 'account_type')->addAttribute('data-required', 'true')->toArray())
            ->add('sub_type', SelectField::class, SelectFieldOption::make()
                ->label(__('Vous etes'))->choices(['' => __('-- Choisir --')])
                ->required()->addAttribute('id', 'sub_type')->addAttribute('data-required', 'true')->toArray())
            ->add('first_name', TextField::class, TextFieldOption::make()
                ->label(trans('plugins/real-estate::account.first_name'))->placeholder(trans('plugins/real-estate::account.first_name'))->required()->addAttribute('data-required', 'true')->toArray())
            ->add('last_name', TextField::class, TextFieldOption::make()
                ->label(trans('plugins/real-estate::account.last_name'))->placeholder(trans('plugins/real-estate::account.last_name'))->required()->addAttribute('data-required', 'true')->toArray())
            ->when(! setting('real_estate_hide_username_in_registration_page', false), function (): void {
                $this->add('username', TextField::class, TextFieldOption::make()
                    ->label(trans('plugins/real-estate::account.username'))->placeholder(trans('plugins/real-estate::account.username'))->required()->addAttribute('data-required', 'true')->toArray());
            })
            ->add('email', EmailField::class, EmailFieldOption::make()
                ->label(trans('plugins/real-estate::account.email'))->placeholder(trans('plugins/real-estate::account.email_placeholder'))->required()->addAttribute('data-required', 'true')->toArray())
            ->add('phone', PhoneNumberField::class, TextFieldOption::make()
                ->label(trans('plugins/real-estate::account.phone_optional'))
                ->when((bool) setting('real_estate_make_account_phone_number_required', false), function (TextFieldOption $f): void { $f->required()->label(trans('plugins/real-estate::account.phone')); })
                ->placeholder(trans('plugins/real-estate::account.phone_placeholder'))->addAttribute('autocomplete', 'tel')->toArray())
            ->add('password', PasswordField::class, TextFieldOption::make()
                ->label(trans('plugins/real-estate::account.form.password'))->placeholder(trans('plugins/real-estate::account.form.password'))->required()->addAttribute('data-required', 'true')->toArray())
            ->add('password_confirmation', PasswordField::class, TextFieldOption::make()
                ->label(trans('plugins/real-estate::account.form.password_confirmation'))->placeholder(trans('plugins/real-estate::account.form.password_confirmation'))->required()->addAttribute('data-required', 'true')->toArray())
            ->add('btn_next', HtmlField::class, ['html' => '<div class="mt-3 text-end"><button type="button" id="btn-next" class="btn btn-primary" disabled style="opacity:0.5;">' . __('Suivant') . ' <i class="ti ti-arrow-right"></i></button></div>'])
            ->add('step1_end', HtmlField::class, ['html' => '</div>'])

            // ============ ETAPE 2 ============
            ->add('step2_start', HtmlField::class, ['html' => '<div id="step2" style="display:none;">'])
            ->add('civilite', HtmlField::class, [
                'html' => '<div class="dynamic-field field-individual" style="display:none;"><label class="form-label">' . __('Civilite') . '</label><select name="civilite" class="form-select"><option value="">' . __('-- Choisir --') . '</option><option value="M.">' . __('M.') . '</option><option value="Mme">' . __('Mme') . '</option></select></div>',
            ])
            ->add('birth_place', HtmlField::class, [
                'html' => '<div class="dynamic-field field-individual" style="display:none;"><label class="form-label">' . __('Lieu de naissance') . '</label><input type="text" name="birth_place" class="form-control"></div>',
            ])
            ->add('nationality', HtmlField::class, [
                'html' => '<div class="dynamic-field field-individual" style="display:none;"><label class="form-label">' . __('Nationalite') . '</label><select name="nationality" class="form-select">' . $this->buildOptions($countries) . '</select></div>',
            ])
            ->add('service_description', HtmlField::class, [
                'html' => '<div class="dynamic-field field-individual" style="display:none;"><label class="form-label">' . __('Breve description de votre service') . '</label><textarea name="service_description" class="form-control" rows="3"></textarea></div>',
            ])
            ->add('company_name', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __("Nom de l'entreprise") . '</label><input type="text" name="company_name" class="form-control"></div>',
            ])
            ->add('legal_form', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Forme juridique') . '</label><select name="legal_form" class="form-select"><option value="">' . __('-- Choisir --') . '</option><option value="sarl">SARL</option><option value="sa">SA</option><option value="eurl">EURL</option><option value="sas">SAS</option><option value="autre">Autre</option></select></div>',
            ])
            ->add('sector', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __("Secteur d'activite") . '</label><input type="text" name="sector" class="form-control"></div>',
            ])
            ->add('company_address', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Adresse du siege') . '</label><input type="text" name="company_address" class="form-control"></div>',
            ])
            ->add('company_city', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Ville du siege') . '</label><input type="text" name="company_city" class="form-control"></div>',
            ])
            ->add('company_phone', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Telephone entreprise') . '</label><input type="tel" name="company_phone" class="form-control"></div>',
            ])
            ->add('company_email', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Email entreprise') . '</label><input type="email" name="company_email" class="form-control"></div>',
            ])
            ->add('company_website', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Site web') . '</label><input type="text" name="company_website" class="form-control"></div>',
            ])
            ->add('company_logo', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Logo entreprise') . '</label><input type="file" name="company_logo" class="form-control" accept="image/*"></div>',
            ])
            ->add('company_description', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __("Description de l'entreprise") . '</label><textarea name="company_description" class="form-control" rows="3"></textarea></div>',
            ])
            ->add('representative_name', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Nom et prenoms du representant') . '</label><input type="text" name="representative_name" class="form-control"></div>',
            ])
            ->add('representative_function', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Fonction du representant') . '</label><input type="text" name="representative_function" class="form-control"></div>',
            ])
            ->add('representative_email', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Email du representant') . '</label><input type="email" name="representative_email" class="form-control"></div>',
            ])
            ->add('representative_phone', HtmlField::class, [
                'html' => '<div class="dynamic-field field-company" style="display:none;"><label class="form-label">' . __('Telephone du representant') . '</label><input type="tel" name="representative_phone" class="form-control"></div>',
            ])
            ->add('address', HtmlField::class, [
                'html' => '<div class="dynamic-field field-all" style="display:none;"><label class="form-label">' . __('Adresse') . '</label><input type="text" name="address" class="form-control"></div>',
            ])
            ->add('city', HtmlField::class, [
                'html' => '<div class="dynamic-field field-all" style="display:none;"><label class="form-label">' . __('Ville') . '</label><input type="text" name="city" class="form-control"></div>',
            ])
            ->add('id_document_type', HtmlField::class, [
                'html' => '<div class="dynamic-field field-all" style="display:none;"><label class="form-label">' . __('Type de piece') . '</label><select name="id_document_type" class="form-select"><option value="">' . __('-- Choisir --') . '</option><option value="cni">CNI</option><option value="passport">Passeport</option></select></div>',
            ])
            ->add('id_document_recto', HtmlField::class, [
                'html' => '<div class="dynamic-field field-all" style="display:none;"><label class="form-label required">' . __('Recto piece') . '</label><input type="file" name="id_document_recto" class="form-control" accept="image/*,.pdf" required></div>',
            ])
            ->add('id_document_verso', HtmlField::class, [
                'html' => '<div class="dynamic-field field-all" style="display:none;"><label class="form-label required">' . __('Verso piece') . '</label><input type="file" name="id_document_verso" class="form-control" accept="image/*,.pdf" required></div>',
            ])
            ->add('photo_selfie', HtmlField::class, [
                'html' => '<div class="dynamic-field field-all" style="display:none;"><label class="form-label">' . __('Photo / Selfie') . '</label><input type="file" name="photo_selfie" class="form-control" accept="image/*"></div>',
            ])
            ->add('agree_terms_and_policy', OnOffCheckboxField::class, CheckboxFieldOption::make()
                ->when($privacyPolicyUrl = theme_option('term_and_privacy_policy_url'), function (CheckboxFieldOption $f, string $url): void { $f->label(trans('plugins/real-estate::account.agree_to_link', ['link' => Html::link($url, trans('plugins/real-estate::account.terms_privacy_policy'), attributes: ['class' => 'text-decoration-underline', 'target' => '_blank'])])); })
                ->when(! $privacyPolicyUrl, function (CheckboxFieldOption $f): void { $f->label(trans('plugins/real-estate::account.agree_to_terms')); })->toArray())
            ->add('btn_back', HtmlField::class, ['html' => '<div class="mt-3 d-flex justify-content-between"><button type="button" id="btn-back" class="btn btn-secondary"><i class="ti ti-arrow-left"></i> ' . __('Retour') . '</button><button type="submit" id="btn-submit" class="btn btn-primary">' . __('S\'inscrire') . ' <i class="ti ti-arrow-right"></i></button></div>'])
            ->add('step2_end', HtmlField::class, ['html' => '</div>'])
            ->add('login', HtmlField::class, ['html' => sprintf('<div class="mt-3 text-center">%s <a href="%s" class="text-decoration-underline">%s</a></div>', trans('plugins/real-estate::account.already_have_account'), route('public.account.login'), trans('plugins/real-estate::account.login'))])
            ->add('filters', HtmlField::class, ['html' => apply_filters(BASE_FILTER_AFTER_LOGIN_OR_REGISTER_FORM, null, Account::class)])
            ->add('dynamic_script', HtmlField::class, ['html' => '<script>
                function initDynamicForm(){var forms=document.querySelectorAll("form");forms.forEach(function(form){var a=form.querySelector("[id$=account_type]"),b=form.querySelector("[id$=sub_type]");if(!a||!b||a.dataset.ini)return;a.dataset.ini="1";function h(){form.querySelectorAll(".dynamic-field").forEach(function(e){e.style.display="none"})}function s(t){form.querySelectorAll(t).forEach(function(e){e.style.display=""})}a.addEventListener("change",function(){var t=this.value;b.innerHTML="";if(t==="individual"){var o={owner:"Proprietaire",tenant:"Locataire",buyer:"Acheteur"};for(var k in o)b.appendChild(new Option(o[k],k));h();s(".field-individual");s(".field-all")}else if(t==="company"){var o={agency:"Agence immobiliere",promoter:"Promoteur",investor:"Investisseur"};for(var k in o)b.appendChild(new Option(o[k],k));h();s(".field-all");s(".field-company")}else h()});h()})}
                document.addEventListener("DOMContentLoaded",function(){initDynamicForm();
                    var btnNext=document.getElementById("btn-next"),btnBack=document.getElementById("btn-back"),step1=document.getElementById("step1"),step2=document.getElementById("step2"),btnSubmit=document.getElementById("btn-submit"),origSubmit=document.querySelector("[type=submit]:not(#btn-submit)"),form=document.querySelector("form");
                    if(origSubmit)origSubmit.style.display="none";
                    if(btnSubmit)btnSubmit.style.display="none";
                    if(btnBack)btnBack.style.display="none";
                    function checkStep1(){var allFilled=true;step1.querySelectorAll("[data-required=true]").forEach(function(el){if(!el.value||el.value==="")allFilled=false;});if(allFilled&&btnNext){btnNext.disabled=false;btnNext.style.opacity="1";}else if(btnNext){btnNext.disabled=true;btnNext.style.opacity="0.5";}}
                    step1.querySelectorAll("[data-required=true]").forEach(function(el){el.addEventListener("input",checkStep1);el.addEventListener("change",checkStep1);});
                    if(btnNext&&step1&&step2){btnNext.addEventListener("click",function(e){checkStep1();if(btnNext.disabled){e.preventDefault();return;}step1.style.display="none";step2.style.display="";if(btnBack)btnBack.style.display="";if(btnSubmit)btnSubmit.style.display="";btnNext.style.display="none";initDynamicForm()})}
                    if(btnBack&&step1&&step2){btnBack.addEventListener("click",function(){step2.style.display="none";step1.style.display="";if(btnNext)btnNext.style.display="";if(btnSubmit)btnSubmit.style.display="none";btnBack.style.display="none"})}
                    checkStep1();
                });
                document.addEventListener("click",function(e){if(e.target.closest("[data-bs-toggle=modal]")||e.target.closest(".login-link, .register-link"))setTimeout(initDynamicForm,300)});new MutationObserver(initDynamicForm).observe(document.body,{childList:true,subtree:true});
            </script>'])
            ->setFormOption('files', true);
    }

    private function buildOptions(array $options): string
    {
        $html = '';
        foreach ($options as $value => $label) {
            $html .= '<option value="' . $value . '">' . $label . '</option>';
        }
        return $html;
    }
}