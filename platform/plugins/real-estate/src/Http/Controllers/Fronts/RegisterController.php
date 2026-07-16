<?php

namespace Botble\RealEstate\Http\Controllers\Fronts;

use Botble\ACL\Traits\RegistersUsers;
use Botble\Base\Facades\EmailHandler;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Media\Facades\RvMedia;
use Botble\RealEstate\Facades\RealEstateHelper;
use Botble\RealEstate\Forms\Fronts\Auth\RegisterForm;
use Botble\RealEstate\Http\Requests\Fronts\Auth\RegisterRequest;
use Botble\RealEstate\Models\Account;
use Botble\RealEstate\Notifications\ConfirmEmailNotification;
use Botble\SeoHelper\Facades\SeoHelper;
use Botble\Theme\Facades\Theme;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;

class RegisterController extends BaseController
{
    use RegistersUsers;

    protected string $redirectTo = '/';

    public function __construct()
    {
        $this->redirectTo = route('public.account.dashboard');
    }

    public function showRegistrationForm()
    {
        abort_unless(RealEstateHelper::isRegisterEnabled(), 404);

        SeoHelper::setTitle(trans('plugins/real-estate::account.register'));

        Theme::addBodyAttributes(['id' => 'page-auth-register']);

        return Theme::scope(
            'real-estate.account.auth.register',
            ['form' => RegisterForm::create()],
            'plugins/real-estate::themes.auth.register'
        )->render();
    }

    public function confirm(int|string $id, Request $request)
    {
        abort_unless(RealEstateHelper::isRegisterEnabled(), 404);

        abort_unless(URL::hasValidSignature($request), 404);

        $account = Account::query()->findOrFail($id);

        $account->confirmed_at = Carbon::now();
        $account->save();

        $this->guard()->login($account);

        return $this
            ->httpResponse()
            ->setNextUrl(route('public.account.dashboard'))
            ->setMessage(trans('plugins/real-estate::account.email_confirmed_success'));
    }

    protected function guard()
    {
        return auth('account');
    }

    public function resendConfirmation(Request $request)
    {
        abort_unless(RealEstateHelper::isRegisterEnabled(), 404);

        $account = Account::query()->where('email', $request->input('email'))->first();

        if (! $account) {
            return $this
                ->httpResponse()
                ->setError()
                ->setMessage(trans('plugins/real-estate::account.account_not_found'));
        }

        $this->sendConfirmationToUser($account);

        return $this
            ->httpResponse()
            ->setMessage(trans('plugins/real-estate::account.confirmation_resent'));
    }

    protected function sendConfirmationToUser(Account $account): void
    {
        $account->notify(app(ConfirmEmailNotification::class));
    }

    public function register(RegisterRequest $request)
    {
        abort_unless(RealEstateHelper::isRegisterEnabled(), 404);

        if (! $request->has('username')) {
            $request->merge(['username' => Account::generateUsername(
                $request->input('first_name'),
                $request->input('last_name')
            )]);
        }

        $account = $this->create($request->input());

        $account->documents()->create([
            'account_type' => $request->input('account_type'),
            'sub_type' => $request->input('sub_type'),
            'civilite' => $request->input('civilite'),
            'birth_place' => $request->input('birth_place'),
            'nationality' => $request->input('nationality'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'id_document_type' => $request->input('id_document_type'),
            'service_description' => $request->input('service_description'),
            'legal_form' => $request->input('legal_form'),
            'sector' => $request->input('sector'),
            'company_name' => $request->input('company_name'),
            'company_address' => $request->input('company_address'),
            'company_city' => $request->input('company_city'),
            'company_phone' => $request->input('company_phone'),
            'company_email' => $request->input('company_email'),
            'company_website' => $request->input('company_website'),
            'company_description' => $request->input('company_description'),
            'representative_name' => $request->input('representative_name'),
            'representative_function' => $request->input('representative_function'),
            'representative_email' => $request->input('representative_email'),
            'representative_phone' => $request->input('representative_phone'),
            'validation_status' => 'pending',
        ]);

        if ($request->hasFile('id_document_recto')) {
            $recto = RvMedia::handleUpload($request->file('id_document_recto'), 0, 'accounts/documents');
            $account->documents()->update(['id_document_recto' => $recto['data']->url]);
        }

        if ($request->hasFile('id_document_verso')) {
            $verso = RvMedia::handleUpload($request->file('id_document_verso'), 0, 'accounts/documents');
            $account->documents()->update(['id_document_verso' => $verso['data']->url]);
        }

        if ($request->hasFile('photo_selfie')) {
            $selfie = RvMedia::handleUpload($request->file('photo_selfie'), 0, 'accounts/documents');
            $account->documents()->update(['photo_selfie' => $selfie['data']->url]);
        }

        if ($request->hasFile('company_logo')) {
            $logo = RvMedia::handleUpload($request->file('company_logo'), 0, 'accounts/documents');
            $account->documents()->update(['company_logo' => $logo['data']->url]);
        }

        event(new Registered($account));

        EmailHandler::setModule(REAL_ESTATE_MODULE_SCREEN_NAME)
            ->setVariableValues([
                'account_name' => $account->name,
                'account_email' => $account->email,
            ])
            ->sendUsingTemplate('account-registered');

        if (setting('verify_account_email', false)) {
            $this->sendConfirmationToUser($account);
            $this->registered($request, $account);

            $message = trans('plugins/real-estate::account.verification_email_sent');

            return $this
                ->httpResponse()
                ->setNextUrl(route('public.account.login'))
                ->with(['auth_warning_message' => $message])
                ->setMessage($message);
        }

        $account->confirmed_at = Carbon::now();
        $account->is_public_profile = false;
        $account->save();

        $this->guard()->login($account);

        return $this
            ->httpResponse()
            ->setNextUrl($this->redirectPath())
            ->setMessage(trans('plugins/real-estate::account.registered_success'));
    }

    protected function create(array $data)
    {
        return Account::query()->forceCreate([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'] ?? null,
            'username' => $data['username'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
        ]);
    }

    public function getVerify()
    {
        abort_unless(RealEstateHelper::isRegisterEnabled(), 404);

        return view('plugins/real-estate::account.auth.verify');
    }
}