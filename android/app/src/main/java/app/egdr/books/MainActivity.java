package app.egdr.books;

import android.app.Activity;
import android.graphics.Canvas;
import android.graphics.Paint;
import android.os.Bundle;
import android.text.InputType;
import android.view.Gravity;
import android.view.View;
import android.view.WindowManager;
import android.widget.Button;
import android.widget.EditText;
import android.widget.LinearLayout;
import android.widget.ScrollView;
import android.widget.TextView;

import org.json.JSONObject;

import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;

public final class MainActivity extends Activity {
    private static final int INK = 0xff182a22;
    private static final int PAPER = 0xfff8f4eb;
    private final BooksApi api = new BooksApi();
    private final ExecutorService worker = Executors.newSingleThreadExecutor();
    private LinearLayout content;
    private TextView status;
    private boolean busy;
    private String login;
    private String reader;
    private String bookPath;
    private String title;
    private int pageCount;

    @Override
    protected void onCreate(Bundle state) {
        super.onCreate(state);
        getWindow().addFlags(WindowManager.LayoutParams.FLAG_SECURE);
        showSignIn();
    }

    @Override
    protected void onDestroy() {
        worker.shutdownNow();
        super.onDestroy();
    }

    private void screen(String heading) {
        var scroll = new ScrollView(this);
        scroll.setFillViewport(true);
        scroll.setBackgroundColor(PAPER);
        content = new LinearLayout(this);
        content.setOrientation(LinearLayout.VERTICAL);
        content.setLayoutDirection(View.LAYOUT_DIRECTION_RTL);
        int spacing = (int) (24 * getResources().getDisplayMetrics().density);
        content.setPadding(spacing, spacing, spacing, spacing);
        scroll.setFitsSystemWindows(true);
        scroll.addView(content);
        setContentView(scroll);
        text(heading, 30);
        status = text("", 15);
        status.setAccessibilityLiveRegion(View.ACCESSIBILITY_LIVE_REGION_POLITE);
        status.setVisibility(View.GONE);
    }

    private TextView text(String value, int size) {
        return text(new TextView(this), value, size);
    }

    private TextView text(TextView view, String value, int size) {
        view.setText(value);
        view.setTextSize(size);
        view.setTextColor(INK);
        view.setGravity(Gravity.START);
        view.setPadding(0, 12, 0, 12);
        content.addView(view);
        return view;
    }

    private void button(String label, Runnable action) {
        var button = new Button(this);
        button.setText(label);
        button.setOnClickListener(view -> {
            if (!busy) action.run();
        });
        content.addView(button);
    }

    private EditText field(String hint, int type) {
        var field = new EditText(this);
        field.setHint(hint);
        field.setInputType(type);
        field.setSingleLine();
        content.addView(field);
        return field;
    }

    private void showSignIn() {
        screen("مكتبة كتب");
        var email = field("البريد الإلكتروني", InputType.TYPE_CLASS_TEXT | InputType.TYPE_TEXT_VARIATION_EMAIL_ADDRESS);
        var password = field("كلمة المرور، ٨ أحرف على الأقل",
                InputType.TYPE_CLASS_TEXT | InputType.TYPE_TEXT_VARIATION_PASSWORD);
        button("دخول", () -> signIn("/sessions", email, password));
        button("إنشاء حساب تجريبي", () -> signIn("/accounts", email, password));
    }

    private void signIn(String path, EditText email, EditText password) {
        String address = email.getText().toString();
        String secret = password.getText().toString();
        run(() -> api.request("POST", path,
                new JSONObject().put("email", address).put("password", secret), null, null), result -> {
            login = result.getString("token");
            password.setText("");
            loadLibrary();
        });
    }

    private void loadLibrary() {
        reader = null;
        screen("مكتبتي");
        button("تحديث", this::loadLibrary);
        button("تسجيل الخروج", this::signOut);
        run(() -> api.request("GET", "/books", null, login, null), result -> {
            title = result.getString("title");
            bookPath = "/books/" + result.getString("id");
            pageCount = result.getInt("pageCount");
            screen("مكتبتي");
            text(title, 24);
            text(result.getString("description"), 18);
            if (result.getBoolean("purchased")) {
                button("اقرأ الكتاب", this::openReader);
            } else if (result.getBoolean("demoPayments")) {
                button("شراء تجريبي بدون خصم", this::purchase);
            } else {
                text("الشراء التجريبي غير مفعّل.", 16);
            }
            button("تسجيل الخروج", this::signOut);
        });
    }

    private void signOut() {
        run(() -> api.request("DELETE", "/sessions/current", null, login, null), result -> {
            login = null;
            reader = null;
            showSignIn();
        });
    }

    private void purchase() {
        run(() -> api.request("POST", bookPath + "/demo-purchase", null, login, null),
                result -> loadLibrary());
    }

    private void openReader() {
        run(() -> api.request("POST", bookPath + "/reader", null, login, null), result -> {
            reader = result.getString("readerToken");
            loadPage(1);
        });
    }

    private void loadPage(int page) {
        run(() -> api.request("GET", bookPath + "/pages/" + page, null, login, reader), result -> {
            screen(title);
            text("صفحة " + page + " من " + pageCount, 16);
            String reference = result.getString("watermark");
            var body = text(new WatermarkedText(reference), result.getString("text"), 23);
            body.setLineSpacing(0, 1.5f);
            body.setTextIsSelectable(false);
            text("مرجع النسخة  " + reference, 15);
            if (page < pageCount) button("الصفحة التالية", () -> loadPage(page + 1));
            if (page > 1) button("الصفحة السابقة", () -> loadPage(page - 1));
            button("العودة للمكتبة", this::loadLibrary);
        });
    }

    private final class WatermarkedText extends TextView {
        private final String reference;
        private final Paint mark = new Paint(Paint.ANTI_ALIAS_FLAG);

        WatermarkedText(String reference) {
            super(MainActivity.this);
            this.reference = reference;
            mark.setColor(0x40182a22);
            mark.setTextSize(13 * getResources().getDisplayMetrics().scaledDensity);
            mark.setTextAlign(Paint.Align.CENTER);
        }

        @Override
        protected void onDraw(Canvas canvas) {
            super.onDraw(canvas);
            for (int row = 0; row < 3; row++) {
                float x = getWidth() * (row == 1 ? 0.65f : 0.35f);
                float y = getHeight() * (row + 1) / 4f;
                canvas.save();
                canvas.rotate(-12, x, y);
                canvas.drawText(reference, x, y, mark);
                canvas.restore();
            }
        }
    }

    private interface Request {
        JSONObject fetch() throws Exception;
    }

    private interface Success {
        void accept(JSONObject result) throws Exception;
    }

    private void message(String value) {
        status.setText(value);
        status.setVisibility(value.isEmpty() ? View.GONE : View.VISIBLE);
    }

    private void run(Request request, Success success) {
        busy = true;
        message("جارٍ التحميل…");
        worker.execute(() -> {
            try {
                JSONObject result = request.fetch();
                runOnUiThread(() -> {
                    if (isDestroyed() || isFinishing()) return;
                    busy = false;
                    message("");
                    try {
                        success.accept(result);
                    } catch (Exception error) {
                        showError(error);
                    }
                });
            } catch (Exception error) {
                runOnUiThread(() -> {
                    if (isDestroyed() || isFinishing()) return;
                    busy = false;
                    showError(error);
                });
            }
        });
    }

    private void showError(Exception error) {
        if (!(error instanceof BooksApi.Failure failure)) {
            message("تعذّر الاتصال أو قراءة الرد. جرّب مرة أخرى.");
            return;
        }
        if (failure.status == 401 && login != null) {
            login = null;
            reader = null;
            showSignIn();
            message("انتهت جلسة الدخول. سجّل الدخول مرة أخرى.");
            return;
        }
        if ("reader_session_expired".equals(failure.getMessage())) {
            reader = null;
            screen("انتهت جلسة القراءة");
            text("افتح الكتاب من المكتبة للمتابعة على هذا الجهاز.", 18);
            button("العودة للمكتبة", this::loadLibrary);
            return;
        }
        message(switch (failure.getMessage()) {
            case "invalid_credentials_format" -> "اكتب بريدًا صالحًا وكلمة مرور من ٨ إلى ١٢٨ حرفًا.";
            case "invalid_login" -> "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
            case "account_exists" -> "البريد مسجّل بالفعل. استخدم زر الدخول.";
            case "purchase_required" -> "اشترِ الكتاب أولًا عشان تفتحه.";
            default -> "تعذّر إتمام الطلب. جرّب مرة أخرى.";
        });
    }
}
