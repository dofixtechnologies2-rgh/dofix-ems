<?php

    namespace App\Http\Controllers;

    use App\Models\Event;
    use App\Models\Meeting;
    use App\Models\Role;
    use App\User;
    use Carbon\Carbon;
    use Illuminate\Http\Request;
    use Illuminate\Contracts\Mail\Mailer;
    use App\Http\Requests;
    use Illuminate\Support\Facades\Hash;
    use App\Models\Employee;
    use App\Models\Client;
    use App\Models\Team;
    use Illuminate\Support\Facades\DB;

    class AuthController extends Controller
    {
        public function __construct(Mailer $mailer)
        {
            $this->mailer = $mailer;
        }

        public function showLogin()
        {
            return view('hrms.auth.login');
        }

        public function doLogin(Request $request)
        {
            $email    = $request->email;
            $password = $request->password;

            $user = User::where('email', $email)->first();
            if ($user) {

                if (\Auth::attempt(['email' => $email, 'password' => $password])) {
                    return redirect()->to('welcome');
                } else {
                    \Session::flash('class', 'alert-danger');
                    \Session::flash('message', 'User id or password does not match!');
                }
            } else {
                \Session::flash('class', 'alert-danger');
                \Session::flash('message', 'User id or password does not match!');
            }

            return redirect()->to('/');
        }

        public function doLogout()
        {
            \Auth::logout();

            return redirect()->to('/');
        }

 public function dashboard(Request $request)
{
    $employeesCount = Employee::count();
    $clientsCount   = Client::count();
    $teamsCount     = Team::count();

    $employees = Employee::orderBy('date_of_joining', 'desc')
            ->take(10)
            ->get();

    $filter = $request->get('filter', 'month');

    if ($filter === 'day') {
        $data = DB::table('employees')
            ->select(DB::raw('DATE(created_at) as label'), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderBy('label')
            ->limit(7)
            ->get();
    } elseif ($filter === 'year') {
        $data = DB::table('employees')
            ->select(DB::raw('YEAR(created_at) as label'), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderBy('label')
            ->get();
    } else { // month
        $data = DB::table('employees')
            ->select(DB::raw('MONTHNAME(created_at) as label'), DB::raw('COUNT(*) as total'))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();
    }

    // Convert to collection of arrays
    $data = collect($data)->map(function($item){
        return [
            'label' => (string) $item->label,
            'total' => (int) $item->total
        ];
    });

    // Prepare labels and values for Blade
    $labels = $data->pluck('label')->toArray();
    $values = $data->pluck('total')->toArray();

    $events = $this->convertToArray(Event::where('date','>',Carbon::now())->orderBy('date','desc')->take(3)->get());
    $meetings = $this->convertToArray(Meeting::where('date','>',Carbon::now())->orderBy('date','desc')->take(3)->get());

    return view('hrms.dashboard', compact(
        'employeesCount','clientsCount','teamsCount','employees', 'events','meetings','filter','labels','values'
    ));
}


public function getChartData(Request $request)
{
    $filter = $request->get('filter', 'month');

    if ($filter === 'day') {
        $data = DB::table('employees')
            ->select(DB::raw('DATE(created_at) as label'), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderBy('label')
            ->limit(7)
            ->get();
    } elseif ($filter === 'year') {
        $data = DB::table('employees')
            ->select(DB::raw('YEAR(created_at) as label'), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderBy('label')
            ->get();
    } else { // month
        $data = DB::table('employees')
            ->select(DB::raw('MONTHNAME(created_at) as label'), DB::raw('COUNT(*) as total'))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();
    }

    // ✅ Convert stdClass array to Collection, then pluck
    $labels = collect($data)->pluck('label')->toArray();
    $values = collect($data)->pluck('total')->toArray();

    return response()->json([
        'labels' => $labels,
        'values' => $values,
    ]);
}





        public function welcome()
        {
            return view('hrms.auth.welcome');
        }

        public function notFound()
        {
            return view('hrms.auth.not_found');
        }

        public function showRegister()
        {
            return view('hrms.auth.register');
        }

        public function doRegister(Request $request)
        {
            return view('hrms.auth.register');
        }

        public function calendar()
        {
            return view('hrms.auth.calendar');
        }

        public function changePassword()
        {
            return view('hrms.auth.change');
        }

        public function processPasswordChange(Request $request)
        {
            $password = $request->old;
            $user     = User::where('id', \Auth::user()->id)->first();


            if (Hash::check($password, $user->password)) {
                $user->password = bcrypt($request->new);
                $user->save();
                \Auth::logout();

                return redirect()->to('/')->with('message', 'Password updated! LOGIN again with updated password.');
            } else {
                \Session::flash('flash_message', 'The supplied password does not matches with the one we have in records');

                return redirect()->back();
            }
        }

        public function resetPassword()
        {
            return view('hrms.auth.reset');
        }

        public function processPasswordReset(Request $request)
        {
            $email = $request->email;
            $user  = User::where('email', $email)->first();

            if ($user) {
                $string = strtolower(str_random(6));


                $this->mailer->send('hrms.auth.reset_password', ['user' => $user, 'string' => $string], function ($message) use ($user) {
                    $message->from('no-reply@dipi-ip.com', 'Digital IP Insights');
                    $message->to($user->email, $user->name)->subject('Your new password');
                });

                \DB::table('users')->where('email', $email)->update(['password' => bcrypt($string)]);

                return redirect()->to('/')->with('message', 'Login with your new password received on your email');
            } else {
                return redirect()->to('/')->with('message', 'Your email is not registered');
            }

        }

        public function convertToArray($values)
        {
            $result = [];
            foreach ($values as $key => $value) {
                $result[$key] = $value;
            }

            return $result;
        }

    }
