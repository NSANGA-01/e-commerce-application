import { router } from "@inertiajs/react";
import { useState } from "react";

export default function DailyOrders({ selectedDate, statistics }) {
    const [date, setDate] = useState(selectedDate);

    function viewReport(event) {
        event.preventDefault();
        router.get(route("admin.reports.daily-orders"), { date });
    }

    const metrics = [
        ["Total orders", statistics.total_orders],
        ["Pending orders", statistics.pending_orders],
        ["Completed orders", statistics.completed_orders],
        [
            "Completed order value",
            `${Number(statistics.completed_value).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            })} RWF`,
        ],
    ];

    return (
        <div className="min-h-screen bg-base-200">
            <div className="navbar bg-base-100 shadow-sm px-4">
                <h1 className="text-xl font-bold">Daily order report</h1>
                <a className="btn btn-sm btn-ghost ml-auto" href={route("admin.orders.index")}>
                    Orders
                </a>
                <button
                    type="button"
                    className="btn btn-sm btn-ghost"
                    onClick={() => router.post(route("admin.logout"))}
                >
                    Logout
                </button>
            </div>
            <main className="max-w-7xl mx-auto p-4 md:p-8 space-y-6">
                <form className="card bg-base-100 shadow-md border border-base-300 p-6 sm:flex-row sm:items-end" onSubmit={viewReport}>
                    <label className="form-control w-full max-w-xs">
                        <span className="label-text mb-2">Report date</span>
                        <input
                            type="date"
                            className="input input-bordered"
                            value={date}
                            onChange={(event) => setDate(event.target.value)}
                            required
                        />
                    </label>
                    <button className="btn btn-primary sm:ml-4" type="submit">
                        View report
                    </button>
                </form>

                <section aria-label={`Order statistics for ${selectedDate}`} className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    {metrics.map(([label, value]) => (
                        <article key={label} className="stat card bg-base-100 shadow-md border border-base-300">
                            <div className="stat-title">{label}</div>
                            <div className="stat-value text-2xl">{value}</div>
                            <div className="stat-desc">{selectedDate}</div>
                        </article>
                    ))}
                </section>
            </main>
        </div>
    );
}
