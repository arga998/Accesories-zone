namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
 
class PagesController extends Controller
{
    public function faq()
    {
        return view('pages.faq');
    }
 
    public function shipping()
    {
        return view('pages.shipping');
    }
 
    public function returns()
    {
        return view('pages.returns');
    }
 
    public function privacy()
    {
        return view('pages.privacy');
    }
 
    public function terms()
    {
        return view('pages.terms');
    }
}